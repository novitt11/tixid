@extends('templates.app')
@section('content')
    @if (Session::get('success'))
<div class="alert alert-success alert-dismissible fade show alert-top-right" role="alert">
    {{Session::get('success')}}
    <button type="button" class="btn-close" data-bs-dismiss="alert" arial-label="Close"></button>
</div>
    @endif
    <div class="container mt-3">
    <div class="d-flex justify-content-end mb-3 mt-4">
       <a href="{{ route('admin.pengguna.export') }}" class="btn btn-secondary me-2"> export (.xlsx)</a>
       <a href="{{route('admin.pengguna.trash')}}" class="btn btn-success me-2">Data Sampah</a>
        <a href="{{route('admin.pengguna.create')}}" class="btn btn-success me-2">Tambah Data</a>
    </div>
    <h5 class>Data Admin&Staff</h5>
    <table class="table my-3 table-bordered" id="usersTable">
        <tr>
            <th></th>
            <th class="text-center">Nama</th>
            <th class="text-center">Email</th>
            <th class="text-center">Role</th>
            <th class="text-center">Aksi</th>
        </tr>
        @foreach ($pengguna as $key=>$pengguna )
<tr>
    <td class="text-center">{{$key +1}}</td>
    <td>{{$pengguna->name}}</td>
    <td>{{$pengguna->email}}</td>
    <td>
    @if($pengguna->role == 'admin')
        <span style="color: blue;">{{$pengguna->role}}</span>
    @elseif($pengguna->role == 'staff')
        <span style="color: green;">{{$pengguna->role}}</span>
    @else
        <span>{{$pengguna->role}}</span>
    @endif
</td>


    <td class="d-flex justify-content-center gap-2">
        <a href="{{route('admin.pengguna.edit',$pengguna->id)}}" class="btn btn-info">Edit</a>
        <form action="{{route('admin.pengguna.delete',$pengguna->id)}}" method="POST">
            @csrf
            @method('DELETE')
        <button class="btn btn-danger">Hapus</button>
        </form>
    </td>
</tr>
        @endforeach
    </table>
</div>
@endsection

@push('script')
    <script>
        $(function(){
            $('#usersTable').DataTable({
                processing: true,
                //data untuk datatable diproses secara serverside (controller)
                serverSide: true,
                //routing menuju fungsi yang memproses data untuk datatable
                ajax: "{{ route('admin.pengguna.datatables') }}",
                //urutan column (td), pastikan urutan sesuai th
                //data: 'nama' -> nama diambil dari rawColumn jika addColumn, atau field dari model fillable
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    { data: 'name', name: 'name'},
                    { data: 'email', name: 'email'},
                    { data: 'role', name: 'role'},
                    { data: 'action', name: 'action'},
                ]
            });
        });
    </script>
@endpush
