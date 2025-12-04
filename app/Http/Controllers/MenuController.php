<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MenuExport;
use Yajra\DataTables\Facades\DataTables;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = Menu::all();
        return view('admin.menu.index', compact('menus'));
    }

    public function chartData()
    {
        $menuActive = Menu::where('available', 1)->count();
        $menuNonActive = Menu::where('available', 0)->count();

        $data = [$menuActive, $menuNonActive];
        return response()->json([
            'data' => $data
        ]);
    }

    public function home()
    {

        $menus = Menu::where('available', 1)->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('menus'));
    }

    public function homeAllMenus(Request $request)
    {
        //ambil value input search name="search_menu"
        $name = $request->search_menu;
        //cek jika input search ada isinya, maka cari data
        if ($name !=""){
            //LIKE : mencari data yang mengandung kata tertentu
            // % dean : mencari kata belakang, % belakang: mencari kata depan, % depan belakang : mencari kata di depan dan belakang
        $menus = Menu::where('name', 'LIKE', '%'.$name.'%')->where('available',1)
        ->orderBy('created_at', 'DESC')->get();
        }else {
            $menus = Menu::where('available', 1)->orderBy('created_at', 'DESC')
            ->get();
        }
        return view('home_menus', compact('menus'));
    }

    public function menuReservations($menu_id, Request $request)
    {
        $priceSort = $request->price;

        if($priceSort){
            $menu = Menu::where('id', $menu_id)->with(relations: ['reservations' => function
            ($q) use ($priceSort) {
                $q->orderBy('price', $priceSort);
         }, 'reservations.restaurant'])->first();
        } else{
              $menu = Menu::where('id', $menu_id)->with(['reservations',
              'reservations.restaurant'])->first();
        }

        // dd($menu['reservations']);
        return view('reservation.detail-menu', compact('menu'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.menu.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'price' => 'required|numeric',
            'chef' => 'required',
            'dietary_rating' => 'required|numeric',
            //mimes -> bentuk file yang di izinkann untuk upload
            'image' => 'required|mimes:png,jpg,jpeg|max:2048',
            'description' => 'required|min:10',
        ], [
            'name.required' => 'Nama menu wajib diisi',
            'category.required' => 'Kategori wajib diisi',
            'price.required' => 'Harga wajib diisi',
            'price.numeric' => 'Harga harus berupa angka',
            'chef.required' => 'Chef wajib diisi',
            'dietary_rating.required' => 'Rating diet wajib diisi',
            'dietary_rating.numeric' => 'Rating diet harus berupa angka',
            'image.required' => 'Gambar wajib diisi',
            'image.mimes' => 'Gambar harus diisi dengan JPG/JPEG/PNG/SVG',
            'description.required' => 'Deskripsi menu wajib diisi',
            'description.min' => 'Deskripsi harus diisi minimal 10 karakter',

        ]);
        /// ambil file yang di upload -> $request->file('nama_inputan')
        $gambar = $request->file('image');
        // buat nama baru di filemay, agar menghindari nama file yang sama
        //nama file yang diinginkan = <random> -image.png
        //getClientOriginalExtension -> untuk mengambil ekstensi file (png/jpg/dll)
        $namaGambar = Str::random(5) . "-image." . $gambar->getClientOriginalExtension();
        //simpan file ke storage, nama file gunakan nama file baru
        //storeAs('namafolder','$namafile, 'public'') : format menyimpan file
        $path = $gambar->storeAs('image', $namaGambar, 'public');
        // dd($path);



        $createData = Menu::create([
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'chef' => $request->chef,
            'dietary_rating' => $request->dietary_rating,
            'description' => $request->description,
            'image' => $path, // path berisi lokasi file yang di simpan dr storeAs()
            'available' => 1
        ]);

        if ($createData) {
            return redirect()->route('admin.menus.index')->with('success', ' Berhasil menambahkan data menu !');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $menu)
    {
        //
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $menu = Menu::find($id);
        return view('admin.menu.edit', compact
        ('menu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    { {
            // dd($request->all());
            $request->validate([
                'name' => 'required',
                'category' => 'required',
                'price' => 'required|numeric',
                'chef' => 'required',
                'dietary_rating' => 'required|numeric',
                //mimes -> bentuk file yang di izinkann untuk upload
                'image' => 'mimes:png,jpg,jpeg|max:2048',
                'description' => 'required|min:10',
            ], [
                'name.required' => 'Nama menu wajib diisi',
                'category.required' => 'Kategori wajib diisi',
                'price.required' => 'Harga wajib diisi',
                'price.numeric' => 'Harga harus berupa angka',
                'chef.required' => 'Chef wajib diisi',
                'dietary_rating.required' => 'Rating diet wajib diisi',
                'dietary_rating.numeric' => 'Rating diet harus berupa angka',
                'image.mimes' => 'Gambar harus diisi dengan JPG/JPEG/PNG/SVG',
                'description.required' => 'Deskripsi menu wajib diisi',
                'description.min' => 'Deskripsi harus diisi minimal 10 karakter',

            ]);
            $menu = Menu::find($id);
            if ($request->file('image')) {

                $fileSebelumnya = storage_path('app/public/' . $menu['image']);
                if (file_exists($fileSebelumnya)) {
                    unlink($fileSebelumnya);
                }
                $gambar = $request->file('image');
                // buat nama baru di filemay, agar menghindari nama file yang sama
                //nama file yang diinginkan = <random> -image.png
                //getClientOriginalExtension -> untuk mengambil ekstensi file (png/jpg/dll)
                $namaGambar = Str::random(5) . "-image." . $gambar->getClientOriginalExtension();
                //simpan file ke storage, nama file gunakan nama file baru
                //storeAs('namafolder','$namafile, 'public'') : format menyimpan file
                $path = $gambar->storeAs('image', $namaGambar, 'public');
            }




            $updateData = Menu::where('id', $id)->update([
                'name' => $request->name,
                'category' => $request->category,
                'price' => $request->price,
                'chef' => $request->chef,
                'dietary_rating' => $request->dietary_rating,
                // sblm ?? (if) steleah ?? (else)
// kalau ada $path (image baru ), ambil sata baru, kalau tidak ada, ambil dr data $menu sblm nya

                'description' => $request->description,
                'image' => $path ?? $menu['image'], // path berisi lokasi file yang di simpan dr storeAs()
                'available' => 1
            ]);

            if ($updateData) {
                return redirect()->route('admin.menus.index')->with('success', ' Berhasil mengubah data menu !');
            } else {
                return redirect()->back()->with('error', 'Data Gagal Ditambahkan');
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $reservations = Reservation::where('menu_id', $id)->count();
        if ($reservations) {
            return redirect()->route('admin.menus.index')->with
            ('failed', 'Tidak dapat menghapus data menu! Data tertaut dengan reservasi ');
        }

        $menu = Menu::findOrFail($id);
        $menu->delete();
        return redirect()->route('admin.menus.index')->with('success', 'Berhasil Menghapus Data!');
    }



    public function toggleStatus($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->available = $menu->available == 1 ? 0 : 1;
        $menu->save();

        return redirect()->route('admin.menus.index')->with('success', 'Status menu berhasil diubah!');
    }

    public function export()
    {
        $fileName = ' data-menu.xlsx';
        return Excel::download(new MenuExport, $fileName);

    }

    public function trash()
    {
        $menuTrash = Menu::onlyTrashed()->get();
        // dd($menuTrash);
        return view('admin.menu.trash', compact('menuTrash'));
    }
    public function restore($id)
    {
        $menu = Menu::onlyTrashed()->find($id);
        // dd($id, $menu);
        if (!$menu) {
            return redirect()->back()->with('error', 'Data tidak ditemukan atau sudah dikembalikan!');
        }
        $menu->restore();
        return redirect()->route('admin.menus.index')->with('success', 'Berhasil mengembalikan data !');
    }
    public function deletePermanent($id)
    {
        $menu = Menu::onlyTrashed()->find($id);
        if (!$menu){
            return redirect()->back()->with('failed', 'Data Tidak Ditemukan');
        }

        if ($menu->image && Storage::disk('public')->exists($menu->image)) {
            Storage::disk('public')->delete($menu->image);
        }
        $menu->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen !');
    }

   public function datatables()
    {
        $movies = Movie::query();

        return DataTables::of($movies)
            ->addIndexColumn()
            ->addColumn('poster_img', function ($movie) {
                $url = asset('storage/' . $movie->poster);
                return '<img src="' . $url . '" width="70">';
            })
            ->addColumn('actived_badge', function ($movie) {
                return $movie->actived
                    ? '<span class="badge bg-success">Aktif</span>'
                    : '<span class="badge bg-secondary">Non-Aktif</span>';
            })
            ->addColumn('action', function ($movie) {
                $btnDetail = '<button type="button" class="btn btn-secondary me-1" onclick=\'showModal(' . json_encode($movie) . ')\'>Detail</button>';
                $btnEdit = '<a href="' . route('admin.movies.edit', $movie->id) . '" class="btn btn-primary me-1">Edit</a>';
                $btnDelete = '<form action="' . route('admin.movies.delete', $movie->id) . '" method="POST" style="display:inline-block">'
                    . csrf_field() . method_field('DELETE') . '
                    <button type="submit" class="btn btn-danger me-1">Hapus</button>
                </form>';

                $btnToggle = '<form action="' . route('admin.movies.toggleStatus', $movie->id) . '" method="POST" style="display:inline-block">'
                    . csrf_field() . method_field('PUT') . '
                    <button type="submit" class="btn btn-warning">'
                    . ($movie->actived ? 'Nonaktifkan' : 'Aktifkan')
                    . '</button>
                </form>';

                return '<div class="d-flex justify-content-center align-items-center flex-wrap">'
                    . $btnDetail . $btnEdit . $btnDelete . $btnToggle . '</div>';
            })
            ->rawColumns(['poster_img', 'actived_badge', 'action'])
            ->make(true);
    }
}
