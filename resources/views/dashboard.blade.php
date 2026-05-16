@extends('layouts.admin')

@section('content')

<h2 class="mb-4">
    Dashboard Admin
</h2>

<div class="row">

    <!-- Total Layanan -->
    <div class="col-md-3 mb-4">

        <div class="card bg-primary text-white shadow">

            <div class="card-body">

                <h5>Total Layanan</h5>

                <h2>{{ $totalLayanan }}</h2>

            </div>

        </div>

    </div>

    <!-- Total Pesanan -->
    <div class="col-md-3 mb-4">

        <div class="card bg-success text-white shadow">

            <div class="card-body">

                <h5>Total Pesanan</h5>

                <h2>{{ $totalPesanan }}</h2>

            </div>

        </div>

    </div>

    <!-- Pending -->
    <div class="col-md-3 mb-4">

        <div class="card bg-warning text-dark shadow">

            <div class="card-body">

                <h5>Pesanan Pending</h5>

                <h2>{{ $pending }}</h2>

            </div>

        </div>

    </div>

    <!-- Selesai -->
    <div class="col-md-3 mb-4">

        <div class="card bg-dark text-white shadow">

            <div class="card-body">

                <h5>Pesanan Selesai</h5>

                <h2>{{ $selesai }}</h2>

            </div>

        </div>

    </div>

</div>

<div class="card shadow">

    <div class="card-body">

        <h4>
            Selamat Datang di Admin Panel
        </h4>

        <p class="mb-0">

            Kelola layanan, pesanan,
            dan data usaha D&W Screen Printing
            melalui dashboard ini.

        </p>

    </div>

</div>

@endsection