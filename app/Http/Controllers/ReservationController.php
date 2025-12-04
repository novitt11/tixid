<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Restaurant;
use App\Models\Menu;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        $movies = Movie::all();

        //with () : mengambil fungsi relasi dari model, untuk mengakses detaol relasi ga cuma primary aja
        $schedules = Schedule::with(['cinema', 'movie'])->get();


        return view('staff.schedules.index', compact('cinemas', 'movies', 'schedules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'restaurant_id'=> 'required',
            'menu_id'=>'required',
            'price'=>'required|numeric',
            'times.*'=>'required',
        ], [


        'restaurant_id.required'=>'Restoran harus dipilih',
        'menu_id.required'=>'menu harus dipilih',
        'price.required'=>'Harga harus diisi',
        'price.numeric'=>'Harga harus diisi',
        'times.*.required'=>'Waktu harus diisi minimal satu data waktu',
        ]);
        //ambil data jika sudah ada berdasarkan restoran dan menu nya yang sama
        $reservation = Reservation::where('restaurant_id', $request->restaurant_id)->where('menu_id',
         $request->menu_id)->first();
        //jika ada data yang restoran dan menu nya sama
        if($reservation){
            //ambil data waktu yang sebelumnya
            $times = $reservation['times'];

        }else{
            //kalau blm ada data, times di buat kosong dlu
            $times =[];

        }
        //gabungkan times seblmnya dengan times baru dari input ($request->times)
        $mergeTimes = array_merge($times, $request->times);
        //jika ada waktu yang sama. hilangkan duplikasi data
        //gunakan data waktu ini untuk database
        $newTimes= array_unique($mergeTimes);

        // updateOrCreate : mengubah data kalau uda ada, tambah kalo blm ada
        $createdData= Reservation::updateOrCreate([
            // acuan update berdasarkan data restoran dan menu yang sama
            'restaurant_id'=>$request->restaurant_id,
            'menu_id'=>$request->menu_id,
        ],[
            'price'=>$request->price,
            'times'=>$newTimes ,
        ]);
        dd($createdData);
        if ($createdData){
            return redirect()->route('staff.reservations.index')->with('success','Berhasil menambah data!');
        }else{
            return redirect()->back()->with('error',"Gagal! coba lagi");
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reservation $reservation, $id)
    {
        $reservation = Reservation::where('id', $id)->with(['restaurant','menu'])->first();
        return view('staff.reservations.edit', compact('reservation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reservation $reservation, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'times.*' => 'required|date_format:H:i'
        ],[
            'price.required' => ' Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'times.*.required'=> ' waktu reservasi harus diisi',
            'times.*.date_format' => 'waktu reservasi harus diisi dengan fromat = jam:menit',


        ]);

        $updateData = Reservation::where ( 'id', $id)-> update([
            'price' => $request->price,
            'times'=> $request->times
        ]);
        if($updateData){

            return redirect()->route('staff.reservations.index')->with('success', 'Berhasil mengubah data !');
        }else{
            return redirect()->back()->with('error','Gagal! coba lagi !');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reservation $reservation, $id)
    {
        Reservation::where('id',$id)->delete();
        return redirect()->route('staff.reservations.index')->with('success', 'Berhasil menghapus data !');
    }

    public function trash()
    {
        // ORM yang di gunakan terkait softdeletes
        //onlyTrashed() -> filter data yang sudah di hapus, detele_at BUKAN NULL
        //restore() -> mengembalikan data yang sudah di hapus (menghapus nilai tanggal pada deleted)

        $reservationTrash = Reservation::with(['restaurant','menu'])->onlyTrashed()->get();
        return view('staff.reservations.trash', compact('reservationTrash'));
    }
    public function restore($id)
    {
        $reservation = Reservation::onlyTrashed()->find($id);
        $reservation->restore();
        return redirect()->route('staff.reservations.index')->with('success', 'Berhasil mengembalikan data !');
    }
 public function deletePermanent($id)
    {
        $reservation = Reservation::onlyTrashed()->find($id);
        $reservation->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen !');
    }
   public function datatables()
    {
        $reservations = Reservation::with(['restaurant' , 'menu'])->get();

        return DataTables::of($reservations)
            ->addIndexColumn()
            ->addColumn('restaurant', function ($reservations) {
                return $reservations->restaurant ? $reservations->restaurant->name : '-';
            })
            ->addColumn('menu', function($reservations) {
                return $reservations->menu ? $reservations->menu->name : '-';
            })
            ->addColumn('price', function($reservations){
                return 'Rp ' . number_format($reservations->price, 0, ',', '.');
            })
            ->addColumn('times', function ($reservations){
                if (!$reservations->times) return '-';
                $times = is_array($reservations->times) ? $reservations->times : explode (',' , $reservations->times);
                $html = '<ul>';
                foreach ($times as $times) {
                    $html .= "<li>{$times}</li>";
                }
                $html .= '</ul>';
                return $html;
            })
            ->addColumn('action', function ($reservations) {
                $btnEdit = '<a href="' . route('staff.reservations.edit', $reservations->id) . '" class="btn btn-primary me-1">Edit</a>';
                $btnDelete = '<form action="' . route('staff.reservations.delete', $reservations->id) . '" method="POST" style="display:inline-block">'
                    . csrf_field() . method_field('DELETE') . '
                    <button type="submit" class="btn btn-danger me-1">Hapus</button>
                </form>';

                return '<div class="d-flex justify-content-center align-items-center flex-wrap">'
                    . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['times', 'action'])
            ->make(true);
    }
}
