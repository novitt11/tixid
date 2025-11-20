@extends('templates.app')

@section('content')
    <div class="container mt-5">
          @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.pengguna.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">Data Sampah pengguna</h3>
        <table class="table table-bordered">
            <tr class="text-center">
                <th>#</th>
                <th>Nama pengguna</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
            @foreach ($penggunaTrash as $key => $pengguna)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    {{-- ambil detail data relasi dari with() $item['namarelasi'] ['data'] --}}
                    <td>{{ $pengguna['name']}}</td>
                    <td>{{ $pengguna['email']}}</td>
                    <td>{{ $pengguna['role']}}</td>
                    <td class="text-center d-flex justify-content-center gap-2">
                        <form action="{{route('admin.pengguna.restore',$pengguna['id'])}}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success mt-2">Kembalikan</button>
                        </form>
                        <form action="{{ route ('admin.pengguna.delete_permanent', $pengguna['id'])}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger mt-2">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
