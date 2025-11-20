@extends('templates.app')

@section('content')
<div class="container my-5">
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('staff.schedules.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAdd">Tambah Jadwal</button>
    </div>

    <table id="scheduleTable" class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Cinema</th>
                <th>Nama Film</th>
                <th>Jam Tayang</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
    </table>
</div>

{{-- Modal Tambah Jadwal --}}
<div class="modal fade" id="modalAdd" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('staff.schedules.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Jadwal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Cinema</label>
                        <select name="cinema_id" class="form-select" required>
                            <option value="">Pilih Cinema</option>
                            @foreach ($cinemas as $cinema)
                                <option value="{{ $cinema->id }}">{{ $cinema->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Film</label>
                        <select name="movie_id" class="form-select" required>
                            <option value="">Pilih Film</option>
                            @foreach ($movies as $movie)
                                <option value="{{ $movie->id }}">{{ $movie->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Harga</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>
                     <div class="mb-3">
                        <label>Jam Tayang</label>
                        <input type="time" name="hours[]" class="form-control" placeholder="Contoh: 12:00, 14:30" required>
                    </div>
                    <input type="hidden" name="active" value="1">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('script')
    <script>
        function addInput() {
            let content = `<input type="time" name="hours[]" class="form-control mt-2">`;
            // tepat content akan di tambahkan
            let wrap = document.querySelector("#additionalInput");
            //karena nnti akan selalu bertambah, agar yang sebelumnya tidak hilang gunakan : +=
            wrap.innerHTML += content;
        }
    //pengecekan php, kalo ada error validasi apapun : $errors->any()
    @if ($errors->any())
        let modalAdd = document.querySelector('#modalAdd');
        //munculkan modal dengan js
        new bootstrap.Modal(modalAdd).show();
    @endif

        $('#scheduleTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('staff.schedules.datatables') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'cinema', name: 'cinema' },
                { data: 'movie', name: 'movie' },
                { data: 'price', name: 'price' },
                { data: 'hours', name: 'hours' },
                { data: 'action', name: 'action' },
            ]
        });
    </script>
@endpush
