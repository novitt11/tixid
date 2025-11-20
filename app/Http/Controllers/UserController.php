<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use App\Exports\UserExport;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pengguna = User::all();
        return view('admin.pengguna.index', compact('pengguna'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pengguna.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:3',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'staff',
        ]);

        return redirect()->route('admin.pengguna.index')->with('success', 'User berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pengguna = User::find($id);
        return view('admin.pengguna.edit', compact('pengguna'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:10',
        ], [
            'name.required' => 'Nama Lengkap Harus diisi',
            'name.min' => 'Nama Lengkap harus minimal 3 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email harus valid',
            'password.min' => 'Password harus minimal 3 karakter',
        ]);

        $user = User::find($id);
        if (!$user) {
            return redirect()->back()->with('failed', 'User tidak ditemukan');
        }

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->role = 'staff'; // bisa diganti jika ingin dinamis
        $user->save();

        return redirect()->route('admin.pengguna.index')->with('success', 'Berhasil mengubah data Admin & Staff!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $deleteData = User::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.pengguna.index')->with('success', 'Berhasil menghapus data Admin & Staff!');
        } else {
            return redirect()->back()->with('failed', 'Gagal menghapus data Admin & Staff!');
        }
    }

    public function signUp(Request $request)
    {
        $request->validate([
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'email' => 'required|email:dns',
            'password' => 'required|min:3'
        ], [
            'first_name.required' => "Nama depan wajib diisi",
            'first_name.min' => 'Nama depan minimal 3 huruf',
            'last_name.required' => 'Nama belakang wajib diisi',
            'last_name.min' => 'Nama belakang minimal 3 huruf',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 3 karakter',
        ]);

        $createUser = User::create([
            'name' => $request->first_name . " " . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        if ($createUser) {
            return redirect()->route('login')->with('success', 'Silahkan login!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    public function loginAuth(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ], [
            'email.required' => 'Email harus diisi',
            'password.required' => 'Password harus diisi',
        ]);

        $data = $request->only(['email', 'password']);

        if (Auth::attempt($data)) {

            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Login Berhasil!');
            } elseif (Auth::user()->role == 'staff') {
                return redirect()->route('staff.dashboard')->with('success', 'Login Berhasil!');
            } else {
                return redirect()->route('home')->with('success', 'Login Berhasil!');
            }

        } else {
            return redirect()->back()->with('error', 'Login Gagal, pastikan email atau
        password benar');
        }
    }


    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Berhasil logout! Silahkan login kembali untuk akses lengkap');
    }

    public function export()
    {
        $fileName = ' data-pengguna.xlsx';
        return Excel::download(new UserExport, $fileName);

    }

    public function trash()
    {
        $penggunaTrash = User::with(['user'])->onlyTrashed()->get();
        return view('admin.pengguna.trash', compact('penggunaTrash'));
    }
    public function restore($id)
    {
        $pengguna = User::onlyTrashed()->find($id);
        if (!$pengguna) {
            return redirect()->back()->with('error', 'Data tidak ditemukan atau sudah dikembalikan!');
        }
        $pengguna->restore();
        return redirect()->route('admin.pengguna.index')->with('success', 'Berhasil mengembalikan data !');
    }
    public function deletePermanent($id)
    {
        $pengguna = User::onlyTrashed()->find($id);

        if (!$pengguna) {
            return redirect()->back()->with('error', 'Data tidak ditemukan di sampah!');
        }

        $pengguna->forceDelete();

        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }

    public function datatables()
    {
        $users = User::query();

        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('action', function ($users) {
                $btnEdit = '<a href="' . route('admin.pengguna.edit', $users->id) . '" class="btn btn-primary me-1">Edit</a>';
                $btnDelete = '<form action="' . route('admin.pengguna.delete', $users->id) . '" method="POST" style="display:inline-block">'
                    . csrf_field() . method_field('DELETE') . '
                    <button type="submit" class="btn btn-danger me-1">Hapus</button>
                </form>';

                return '<div class="d-flex justify-content-center align-items-center flex-wrap">'
                    . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }



}
