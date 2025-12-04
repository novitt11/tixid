 <?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RestaurantExport;
use Yajra\DataTables\Facades\DataTables;

class RestaurantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $restaurants = Restaurant::all();
        return view('admin.restaurant.index', compact('restaurants'));
        // compact untuk di kirim ke blade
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
        //validasi
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10',
        ], [
            'name.required' => 'Nama restoran harus diisi',
            'name.min' => 'Nama Wajib diisi minimal 3 huruf',
            'location.required' => 'Lokasi Restoran harus diisi',
            'location.min' => 'Lokasi wajib diisi minimal 10 huruf',
        ]);
        // kirim data
        $createRestaurant = Restaurant::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);

        //redirect/perpindahan halaman
        if ($createRestaurant) {
            return redirect()->route('admin.restaurants.index')->with('success', 'Berhasil membuat data restoran!');
        } else {
            return redirect()->back()->with('failed', 'Gagal membuat data restoran');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $restaurant = Restaurant::find($id);
        return view('admin.restaurant.edit', compact('restaurant'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10'
        ], [
            'name.required' => 'Nama Restoran Harus diisi',
            'name.min' => 'Nama Restoran harus diisi dengan minimal 3 karakter',
            'location.required' => 'Lokasi Restoran harus diisi',
            'location.min' => 'Lokasi Restoran harus diisi minimal denhgan 10 karakter'
        ]);
        $updateData = Restaurant::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location
        ]);
        if ($updateData) {
            return redirect()->route('admin.restaurants.index')->with('success', 'Berhasil mengubah data restoran!');
        } else {
         return redirect()->back()->with('failed', 'Gagal! silahkan coba lagi');

        }
    }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $reservations = Reservation::where('restaurant_id', $id)->count();
        if ($reservations) {
            return redirect()->route('admin.restaurants.index')->with
            ('failed', 'Tidak dapat menghapus data restoran! Data tertaut dengan reservasi ');
        }

        $deleteData = Restaurant::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.restaurants.index')->with('success', 'Berhasil menghapus data restoran!');
        } else {
            return redirect()->back()->with('failed', 'Gagal menghapus data restoran!');
        }
    }

    public function restaurantList()
    {
        $restaurants = Restaurant::all();
        return view('reservation.restaurants', compact('restaurants'));
    }


    public function restaurantReservations($restaurant_id)
    {
        //whereHas ('namarelasi', function($q) {...} : argumen 1 (nama relasi) wajib, argumen 2 (func untuk filter pada relasi optional)
        //whereHas ('namarelasi') -> Menu : whereHas ('reservations') mengambil data menu hanya yg memiliki relasi (memiliki data) reservations
        $reservations = Reservation::where('restaurant_id',$restaurant_id)->with('menu')->whereHas('menu',function($q){
            $q->where('available', 1);

        })->get();
        return view('reservation.restaurant-reservations', compact('reservations'));
    }

        // ORM yang di gunakan terkait softdeletes
        //onlyTrashed() -> filter data yang sudah di hapus, detele_at BUKAN NULL
        //restore() -> mengembalikan data yang sudah di hapus (menghapus nilai tanggal pada deleted)
     public function trash()
    {
        $restaurantTrash = Restaurant::onlyTrashed()->get();
        return view('admin.restaurant.trash', compact('restaurantTrash'));
    }
    public function restore($id)
    {
        $restaurant = Restaurant::onlyTrashed()->find($id);
        $restaurant->restore();
        return redirect()->route('admin.restaurants.index')->with('success', 'Berhasil mengembalikan data !');
    }
 public function deletePermanent($id)
    {
        $restaurant = Restaurant::onlyTrashed()->find($id);
        $restaurant->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen !');
    }



    public function export()
    {
        $fileName = ' data-Bioskop.xlsx';
        return Excel::download(new CinemaExport, $fileName);

    }

     public function datatables()
    {
        $restaurants = Restaurant::query();

        return DataTables::of($restaurants)
        ->addIndexColumn()
        ->addColumn('action', function($restaurants){
            $btDetail = '<button type="button" class="btn btn-secondary me-1"
            onclick=\'showModal(' .json_encode($restaurants) . ')\'>Detail</button>';
            $btnEdit = '<a href="' . route('admin.restaurants.edit', $restaurants->id) . '" class="btn btn-primary">Edit</a>';
            $btDelete = ' <form action="' . route('admin.restaurants.delete',
            $restaurants->id) . '" method="POST"  style="display:inline-block">
            ' . csrf_field() . method_field('DELETE') . '
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>';
            return '<div class="d-flex justify-content-center align-items-center
            gap-2">' . $btDetail . $btnEdit . $btDelete . '</div>';
        })
        ->rawColumns(['action'])
        ->make(true);

    }

}
