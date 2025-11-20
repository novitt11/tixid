@extends('templates.app')

@section('content')
<div class="container mt-5">
    @if (Session::get('success'))
    <div class="alert alert-success">
        {{ Session::get('success') }}
    </div>
    @endif
      @if (Session::get('failed'))
    <div class="alert alert-danger">
        {{ Session::get('failed') }}
    </div>
    @endif


    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.movies.export') }}" class="btn btn-secondary me-2"> export (.xlsx)</a>
        <a href="{{route('admin.movies.trash')}}" class="btn btn-success me-2">Data Sampah</a>
        <a href="{{ route('admin.movies.create') }}" class="btn btn-success me-2">Tambah data</a>
    </div>

    <h5>Data Film</h5>


    <table class="table table-bordered" id="moviesTable">
        <tr>
            <th>#</th>
            <th>Poster</th>
            <th>Judul Film</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        @foreach ($movies as $key => $item)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>
                <img src="{{ asset('storage/' . $item->poster) }}" width="120px" alt="Poster">
            </td>
            <td>{{ $item->title }}</td>

                <td>
                        @if ($item['actived'] == 1)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>



            <td class="d-flex">
                <button class="btn btn-secondary me-2" onclick="showModal({{ $item }})">Detail</button>

                <a href="{{ route('admin.movies.edit', $item->id) }}" class="btn btn-primary me-2">Edit</a>

                <form action="{{ route('admin.movies.delete', $item->id) }}" method="POST" class="me-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>

                <form action="{{ route('admin.movies.toggleStatus', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @if ($item->actived == 1)
                    <button type="submit" class="btn btn-warning">Non Aktifkan</button>

                    @endif
                </form>
            </td>
        </tr>
        @endforeach
    </table>

    <!-- Modal Detail -->
    <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Film</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalDetailBody">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    function showModal(item){
        let image = "{{ asset('storage/') }}/" + item.poster;
        let content = `
            <div class="d-block mx-auto my-2">
                <img src="${image}" width="120" alt="Poster">
            </div>
            <ol>
                <li>Judul: ${item.title}</li>
                <li>Durasi: ${item.duration}</li>
                <li>Genre: ${item.genre}</li>
                <li>Sutradara: ${item.director}</li>
                <li>Usia Minimal: <span class="badge bg-danger">${item.age_rating}+</span></li>
                <li>Sinopsis: ${item.description}</li>
            </ol>
        `;
        document.querySelector("#modalDetailBody").innerHTML = content;
        new bootstrap.Modal(document.querySelector("#modalDetail")).show();
    }

    $(function () {
        $('#moviesTable').DataTable({
            processing: true,
            //data untuk datable diproses secra server side ( contrller )
            serverSide: true,
            //routing menuju fungsi yang memprosses data untuk datable
            ajax: "{{ route('admin.movies.datatables') }}",
            //urutan column (td), pastikan urutan sesuai th
            //data: 'nama' -> nama diambil dari rawColumn jika addColumns,atau field dari model fillable
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false,
                searchable: false},
                {data: 'poster_img', name: 'poster_img', orderable: false,
                searchable: false},
                {data: 'title', name: 'title'},
                {data: 'actived_badge', name: 'actived_badge'},
                {data: 'action', name: 'action', orderable:
                false, searchable: false},

            ]
        });

    });
</script>
@endpush
