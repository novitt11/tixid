<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PromoExport;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::orderBy('created_at', 'desc')->get();
        return view('staff.promo.index', compact('promos'));
    }

    public function home()
    {
        $promos = Promo::where('active', 1)->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('promos'));
    }

    public function homeAllpromos()
    {
        $promos = Promo::where('active', 1)->orderBy('created_at', 'DESC')->get();
        return view('home_promos', compact('promos'));
    }

    public function create()
    {
        return view('staff.promo.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'promo' => 'required|string|max:255',
            'tipe_promo' => 'required|in:percent,fixed',
            'diskon' => 'required|integer|min:0',
        ]);

        Promo::create([
            'promo' => $validated['promo'],
            'tipe_promo' => $validated['tipe_promo'],
            'diskon' => $validated['diskon'],
            'active' => 1,
        ]);

        return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil dibuat.');
    }

    public function edit($id)
    {
        $promo = Promo::find($id);
        return view('staff.promo.edit', compact('promo'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'promo' => 'required|string|max:255',
            'tipe_promo' => 'required|in:percent,fixed',
            'diskon' => 'required|integer|min:0',
        ], [
            'promo.required' => 'Promo Harus diisi',
            'tipe_promo.required' => 'Tipe promo harus diisi',
            'diskon.required' => 'Diskon harus diisi',
        ]);

        $updateData = Promo::where('id', $id)->update([
            'promo' => $request->promo,
            'tipe_promo' => $request->tipe_promo,
            'diskon' => $request->diskon,
        ]);

        if ($updateData) {
            return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil diperbarui.');
        } else {
            return redirect()->back()->with('failed', 'Gagal! silahkan coba lagi');
        }
    }

    public function destroy(Promo $promo)
    {
        $promo->delete();
        return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil dihapus.');
    }

    public function toggle($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->active = $promo->active == 1 ? 0 : 1;
        $promo->save();

        return redirect()->route('staff.promo.index')->with('success', 'Status promo berhasil diubah!');
    }

    public function export()
    {
        return Excel::download(new PromoExport, 'data-promo.xlsx');
    }

    public function trash()
    {
        $promoTrash = Promo::onlyTrashed()->get();
        return view('staff.promo.trash', compact('promoTrash'));
    }

    public function restore($id)
    {
        $promo = Promo::onlyTrashed()->find($id);
        $promo->restore();
        return redirect()->route('staff.promo.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $promo = Promo::onlyTrashed()->find($id);
        $promo->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }
 public function datatables()
    {
        $promos = Promo::query();

        return DataTables::of($promos)
    ->addIndexColumn()
    ->addColumn('actived_badge', function ($promos) {
        if ($promos->active == 1) {
            return '<span class="badge bg-success">Aktif</span>';
        } else {
            return '<span class="badge bg-danger">Non Aktif</span>';
        }
    })
    ->addColumn('action', function($promos){
        $btDetail = '<button type="button" class="btn btn-secondary me-1"
            onclick=\'showModal(' . json_encode($promos) . ')\'>Detail</button>';

        $btnEdit = '<a href="' . route('staff.promo.edit', $promos->id) . '" class="btn btn-primary me-1">Edit</a>';

        $btDelete = '<form action="' . route('staff.promo.delete', $promos->id) . '" method="POST" style="display:inline-block">'
            . csrf_field() . method_field('DELETE') . '
            <button type="submit" class="btn btn-danger me-1">Hapus</button>
        </form>';

        $btnToggle = '
            <form action="' . route('staff.promo.toggle', $promos->id) . '" method="POST" style="display:inline-block">'
            . csrf_field() . method_field('PUT') . '
            <button type="submit" class="btn btn-warning">'
            . ($promos->active == 1 ? 'Nonaktifkan' : 'Aktifkan') . '</button>
            </form>';

        return '<div class="d-flex justify-content-center align-items-center flex-wrap">'
            . $btnEdit . $btDelete . $btnToggle . '</div>';
    })
    ->rawColumns(['actived_badge', 'action'])
    ->make(true);

    }

}
