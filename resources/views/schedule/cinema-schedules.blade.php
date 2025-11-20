@extends('templates.app')

@section('content')
    <div class="container my-5 card">
        <div class="card-body">
            <i class="fa-solid fa-location-dot me-3"></i>{{ $schedules[0]['cinema']['location'] }}
            <hr>
            @foreach ($schedules as $schedule)
                <div class="my-2">
                    <div class="d-flex">
                        <div style="width: 150px; height: 200px">
                            <img src="{{ asset('storage/' . $schedule['movie']['poster']) }}"
                                alt="{{ $schedule['title'] }}"class="w-100 rounded">
                        </div>
                        <div class="ms-5 mt-4">
                            <h5 class="fw-bold">{{ $schedule['movie']['title'] }}</h5>
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <td> <b class="text-secondary">Genre</b></td>
                                    <td class="ps-3">{{ $schedule['movie']['genre'] }}</td>
                                </tr>
                                <tr>
                                    <td> <b class="text-secondary">Durasi</b></td>
                                    <td class="ps-3">{{ $schedule['movie']['duration'] }}</td>
                                </tr>
                                <tr>
                                    <td> <b class="text-secondary">Sutradara</b></td>
                                    <td class="ps-3">{{ $schedule['movie']['director'] }}</td>
                                </tr>
                                <tr>
                                    <td> <b class="text-secondary">Rating Usia</b></td>
                                    <td class="ps-3"><span
                                            class="badge bg-danger">{{ $schedule['movie']['age_rating'] }}+</span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="w-100 my-3">
                        <div class="d-flex justify-content-end">
                            <div>
                                <b>RP. {{ number_format($schedule['price'], 0, ',', '.') }}</b>
                            </div>
                        </div>
                        <div class="d-flex gap-3 ps-3 my-2">
                            {{-- looping harus dari schedule --}}
                            @foreach ($schedule['hours'] as $index => $hours)
                                <button class="btn btn-outline-secondary me-2"
                                    onclick="selectHour('{{ $schedule->id }}', '{{ $index }}', this)">
                                    {{ $hours }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
                <hr>
            @endforeach
        </div>
    </div>

    <div class="w-100 fixed-bottom bg-light text-center py-2" id="wrapBtn">
        <a href="javascript:void(0)" id="btnTiket"> BELI TIKET</a>
    </div>
@endsection

@push('script')
    <script>
        let btnBefore = null;

        function selectHour(scheduleId, hourId, element) {
            if (btnBefore) {
                btnBefore.style.background = '';
                btnBefore.style.color = '';
                btnBefore.style.borderColor = '';
            }
            element.style.background = '#112646';
            element.style.color = 'white';
            element.style.borderColor = '#1126646';
            btnBefore = element;

            let wrapBtn = document.querySelector("#wrapBtn");
            let btnTiket = document.querySelector("#btnTiket");
            //warna biru di tulisan beli tiket
            wrapBtn.style.background = "#112646";
            //hapus class bg-light
            wrapBtn.classList.remove("bg-light");
            //teks di herf warna putih
            btnTiket.style.color = "white";

            //mengarahkan ke route web.php
            let url = "{{ route('schedules.seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId']) }}"
                .replace(':scheduleId', scheduleId)
                .replace(':hourId', hourId);

            // replace ->mengganti ":" menjadi data asli dari variable js
            // (parameter fungsi). mengisi path dinamis web .php
            //simpan url di href
            btnTiket.href = url
        }
    </script>
@endpush
