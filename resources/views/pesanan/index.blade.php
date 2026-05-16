@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="fw-bold">
        Data Pesanan
    </h2>

    <div>

        <a href="/pesanan-pdf"
           class="btn btn-danger">

            Export PDF

        </a>

        <a href="/pesanan/create"
           class="btn btn-primary">

            Tambah Pesanan

        </a>

    </div>

</div>

<table class="table table-bordered table-striped">

    <thead class="table-dark">

        <tr>

            <th>No</th>
            <th>Customer</th>
            <th>Layanan</th>
            <th>Jumlah</th>
            <th>Ukuran</th>
            <th>Desain</th>
            <th>Status</th>
            <th>Aksi</th>

        </tr>

    </thead>

    <tbody>

        @foreach($pesanans as $pesanan)

        <tr>

            <td>
                {{ $loop->iteration }}
            </td>

            <td>
                {{ $pesanan->user->name }}
            </td>

            <td>
                {{ $pesanan->layanan->nama_layanan }}
            </td>

            <td>
                {{ $pesanan->jumlah }}
            </td>

            <td>
                {{ $pesanan->ukuran }}
            </td>

            <td>

                @if($pesanan->desain)

                    <a href="{{ asset('storage/'.$pesanan->desain) }}"
                       target="_blank"
                       class="btn btn-info btn-sm">

                        Lihat Desain

                    </a>

                @endif

            </td>

            <td>

                @if($pesanan->status == 'Pending')

                    <span class="badge bg-warning">

                        Pending

                    </span>

                @elseif($pesanan->status == 'Diproses')

                    <span class="badge bg-primary">

                        Diproses

                    </span>

                @elseif($pesanan->status == 'Selesai')

                    <span class="badge bg-success">

                        Selesai

                    </span>

                @endif

            </td>

            <td>

                <a href="/pesanan/{{ $pesanan->id }}/edit"
                   class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form action="/pesanan/{{ $pesanan->id }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger btn-sm">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endsection