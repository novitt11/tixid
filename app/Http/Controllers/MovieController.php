<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MovieExport;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::all();
        return view('admin.movie.index', compact('movies'));
    }

    public function chartData()
    {
        $movieActive = Movie::where('actived', 1)->count();
        $movieNonActive = Movie::where('actived', 0)->count();

        $data = [$movieActive, $movieNonActive];
        return response()->json([
            'data' => $data
        ]);
    }

    public function home()
    {

        $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('movies'));
    }

    public function homeAllMovies(Request $request)
    {
        //ambil value input search name="search_movie"
        $title = $request->search_movie;
        //cek jika input search ada isinya, maka cari data
        if ($title !=""){
            //LIKE : mencari data yang mengandung kata tertentu
            // % dean : mencari kata belakang, % belakang: mencari kata depan, % depan belakang : mencari kata di depan dan belakang
        $movies = Movie::where('title', 'LIKE', '%'.$title.'%')->where('actived',1)
        ->orderBy('created_at', 'DESC')->get();
        }else {
            $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')
            ->get();
        }
        return view('home_movies', compact('movies'));
    }

    public function movieSchedules($movie_id, Request $request)
    {
        $priceSort = $request->price;

        if($priceSort){
            $movie = Movie::where('id', $movie_id)->with(relations: ['schedules' => function
            ($q) use ($priceSort) {
                $q->orderBy('price', $priceSort);
         }, 'schedules.cinema'])->first();
        } else{
              $movie = Movie::where('id', $movie_id)->with(['schedules',
              'schedules.cinema'])->first();
        }

        // dd($movie['schedules']);
        return view('schedule.detail-film', compact('movie'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required',
            'genre' => 'required',
            'duration' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            //mimes -> bentuk file yang di izinkann untuk upload
            'poster' => 'required|mimes:png,jpg,jpeg|max:2048',
            'description' => 'required|min:10',
        ], [
            'title.required' => 'Judul wajib diisi',
            'genre.required' => 'Genre wajib diisi',
            'duration.required' => 'Durasi wajib diisi',
            'director.required' => 'Director wajib diisi',
            'age_rating.required' => 'Usia Minimal wajib diisi',
            'age_rating.numeric' => 'Usia Minimal penonton harus berupa angka',
            'poster.required' => 'Poster wajib diisi',
            'poster.mimes' => 'Poster harus diisi dengan JPG/JPEG/PNG/SVG',
            'description.required' => 'Sinopsis film wajib diisi',
            'description.min' => 'Sinopsis harus diisi minimal 10 karakter',

        ]);
        /// ambil file yang di upload -> $request->file('nama_inputan')
        $gambar = $request->file('poster');
        // buat nama baru di filemay, agar menghindari nama file yang sama
        //nama file yang diinginkan = <random> -poster.png
        //getClientOriginalExtension -> untuk mengambil ekstensi file (png/jpg/dll)
        $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
        //simpan file ke storage, nama file gunakan nama file baru
        //storeAs('namafolder','$namafile, 'public'') : format menyimpan file
        $path = $gambar->storeAs('poster', $namaGambar, 'public');
        // dd($path);



        $createData = Movie::create([
            'title' => $request->title,
            'genre' => $request->genre,
            'duration' => $request->duration,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'description' => $request->description,
            'poster' => $path, // path berisi lokasi file yang di simpan dr storeAs()
            'actived' => 1
        ]);

        if ($createData) {
            return redirect()->route('admin.movies.index')->with('success', ' Berhasil password minimal data film !');
        } else {
            return redirect()->back()->with('error', 'Data Gagal Ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $movie = Movie::find($id);
        return view('admin.movie.edit', compact
        ('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    { {
            // dd($request->all());
            $request->validate([
                'title' => 'required',
                'genre' => 'required',
                'duration' => 'required',
                'director' => 'required',
                'age_rating' => 'required|numeric',
                //mimes -> bentuk file yang di izinkann untuk upload
                'poster' => 'mimes:png,jpg,jpeg|max:2048',
                'description' => 'required|min:10',
            ], [
                'title.required' => 'Judul wajib diisi',
                'genre.required' => 'Genre wajib diisi',
                'duration.required' => 'Durasi wajib diisi',
                'director.required' => 'Director wajib diisi',
                'age_rating.required' => 'Usia Minimal wajib diisi',
                'age_rating.numeric' => 'Usia Minimal penonton harus berupa angka',
                'poster.mimes' => 'Poster harus diisi dengan JPG/JPEG/PNG/SVG',
                'description.required' => 'Sinopsis film wajib diisi',
                'description.min' => 'Sinopsis harus diisi minimal 10 karakter',

            ]);
            $movie = Movie::find($id);
            if ($request->file('poster')) {

                $fileSebelumnya = storage_path('app/public/' . $movie['poster']);
                if (file_exists($fileSebelumnya)) {
                    unlink($fileSebelumnya);
                }
                $gambar = $request->file('poster');
                // buat nama baru di filemay, agar menghindari nama file yang sama
                //nama file yang diinginkan = <random> -poster.png
                //getClientOriginalExtension -> untuk mengambil ekstensi file (png/jpg/dll)
                $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
                //simpan file ke storage, nama file gunakan nama file baru
                //storeAs('namafolder','$namafile, 'public'') : format menyimpan file
                $path = $gambar->storeAs('poster', $namaGambar, 'public');
            }




            $updateData = Movie::where('id', $id)->update([
                'title' => $request->title,
                'genre' => $request->genre,
                'duration' => $request->duration,
                'director' => $request->director,
                'age_rating' => $request->age_rating,
                // sblm ?? (if) steleah ?? (else)
// kalau ada $path (poster baru ), ambil sata baru, kalau tidak ada, ambil dr data $movie sblm nya

                'description' => $request->description,
                'poster' => $path ?? $movie['poster'], // path berisi lokasi file yang di simpan dr storeAs()
                'actived' => 1
            ]);

            if ($updateData) {
                return redirect()->route('admin.movies.index')->with('success', ' Berhasil mengubah data film !');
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
        $schedules = Schedule::where('movie_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.movies.index')->with
            ('failed', 'Tidak dapat menghapus data bioskop! Data tertaut dengan jadwal tayang ');
        }

        $movie = Movie::findOrFail($id);
        $movie->delete();
        return redirect()->route('admin.movies.index')->with('success', 'Berhasil Menghapus Data!');
    }



    public function toggleStatus($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->actived = $movie->actived == 1 ? 0 : 1;
        $movie->save();

        return redirect()->route('admin.movies.index')->with('success', 'Status film berhasil diubah!');
    }

    public function export()
    {
        $fileName = ' data-film.xlsx';
        return Excel::download(new MovieExport, $fileName);

    }

    public function trash()
    {
        $movieTrash = Movie::onlyTrashed()->get();
        // dd($movieTrash);
        return view('admin.movie.trash', compact('movieTrash'));
    }
    public function restore($id)
    {
        $movie = Movie::onlyTrashed()->find($id);
        // dd($id, $movie);
        if (!$movie) {
            return redirect()->back()->with('error', 'Data tidak ditemukan atau sudah dikembalikan!');
        }
        $movie->restore();
        return redirect()->route('admin.movies.index')->with('success', 'Berhasil mengembalikan data !');
    }
    public function deletePermanent($id)
    {
        $movie = Movie::onlyTrashed()->find($id);
        if (!$movie){
            return redirect()->back()->with('failed', 'Data Tidak Ditemukan');
        }

        if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
            Storage::disk('public')->delete($movie->poster);
        }
        $movie->forceDelete();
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
