@extends('templates.app')

@section('content')
<div class="container my-5">
    {{--form search menggunakan get karena formnya manggil atau memunculkan data data bukan nyimpen data, action nya kosong untuk diarahkan ke proses yang sama (tetap di sini)--}}
    <form action="" method="GET">
        @csrf
        <div class="row">
            <div class="col-10">
                <input type="text" name="search_movie" placeholder="Cari Judul Flim..." class="form-control">
            </div>
            <div class="col-2">
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
        </div>
    </form>
<div class=" mt-3 d-flex justify-content-center container d-flex flex-wrap gap-2">
    @foreach ($movies as $movie)
    <div class="card" style="width: 18rem;">
        <img src="{{ asset('storage/' . $movie->poster) }}" class="card-img-top" alt="{{ $movie->title }}" />
        <div class="card-body text-center p-2">
            <h5 class="fw-bold mb-3">{{ $movie->title }}</h5>
            <a href="{{ route('schedules.detail', $movie['id']) }}" class="btn btn-primary w-100 fw-bold text-warning">Beli tiket</a>
        </div>
    </div>
    @endforeach
</div>
</div>
@endsection
