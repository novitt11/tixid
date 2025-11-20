@extends('templates.app')
@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promo.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('staff.promo.export')}}" class="btn btn-secondary
             me-2">Export (.xlsx) </a>
            <a href="{{ route('staff.promo.create') }}" class="btn btn-success">Tambah data</a>
        </div>
        <h5 class="mt-3">Data Promo</h5>
        <table class="table table-bordered" id="promoTable">
            <tr>
                <th>No</th>
                <th>Kode Promo</th>
                <th>discount</th>
                <th>type</th>
                <th>status</th>
                <th>aksi</th>
            </tr>
            @foreach ($promos as $key => $promo)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $promo['promo']}}</td>
                    <td>{{ $promo['diskon']}}</td>
                    <td>{{ $promo['tipe_promo'] }}</td>
                    <td>
                        @if($promo['status'] == 1)
                        <span class="badge bg-success">aktif</span>
                        @else
                        <span class="badge bg-secondary">non aktif</span>
                        @endif
                    </td>
                    <td class="d-flex justify-content-center">
                        <a href="{{route('staff.promo.edit', $promo['id'])}}" class="btn btn-primary me-2">Edit</a>
                        <form action="{{route('staff.promo.delete',$promo['id'])}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger me-2">hapus</button>
                        </form>
                        <form action="{{route('staff.promo.toggle',$promo->id)}}" method="POST">
                            @csrf
                            @method('PUT')
                        @if ($promo['status'] == 1)
                          <button type="submit" class="btn btn-warning me-2">nonaktif</button>
                          @else
                          <button type="submit" class="btn btn-success">aktifkan</button>
                        @endif
                        </form>
                    </td>
                </tr>
                @endforeach
        </table>
    </div>
    @endsection

    @push('script')
<script>
 $(function () {
        $('#promoTable').DataTable({
            processing: true,
            //data untuk datable diproses secra server side ( contrller )
            serverSide: true,
            //routing menuju fungsi yang memprosses data untuk datable
            ajax: "{{ route('staff.promo.datatables') }}",
            //urutan column (td), pastikan urutan sesuai th
            //data: 'nama' -> nama diambil dari rawColumn jika addColumns,atau field dari model fillable
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false,
                searchable: false},
                {data: 'promo', name: 'promo'},
                {data: 'diskon', name: 'diskon'},
                {data: 'tipe_promo', name: 'tipe_promo'},
                {data: 'actived_badge', name: 'actived_badge'},
                {data: 'action', name: 'action', orderable:
                false, searchable: false},
            ]
        });

    });
</script>
@endpush

