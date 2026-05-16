@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <h2>Data Layanan</h2>

    <a href="/layanan/create"
       class="btn btn-primary">
        Tambah Layanan
    </a>

</div>

<table class="table table-bordered table-striped">

    <thead class="table-dark">

        <tr>
            <th>No</th>
            <th>Nama Layanan</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Gambar</th>
            <th width="200">Aksi</th>
        </tr>

    </thead>

    <tbody>

        @foreach($layanans as $layanan)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $layanan->nama_layanan }}</td>

            <td>
                Rp {{ number_format($layanan->harga) }}
            </td>

            <td>{{ $layanan->deskripsi }}</td>

            <td>

                @if($layanan->gambar)

                    <img src="{{ asset('storage/'.$layanan->gambar) }}"
                         width="100"
                         class="rounded">

                @endif

            </td>

            <td>

                <a href="/layanan/{{ $layanan->id }}/edit"
                   class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form action="/layanan/{{ $layanan->id }}"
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