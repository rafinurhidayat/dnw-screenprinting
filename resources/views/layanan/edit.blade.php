@extends('layouts.admin')

@section('content')

<h2 class="mb-4">
    Edit Layanan
</h2>

<form action="/layanan/{{ $layanan->id }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label class="form-label">
            Nama Layanan
        </label>

        <input type="text"
               name="nama_layanan"
               value="{{ $layanan->nama_layanan }}"
               class="form-control">

    </div>

    <div class="mb-3">

        <label class="form-label">
            Harga
        </label>

        <input type="number"
               name="harga"
               value="{{ $layanan->harga }}"
               class="form-control">

    </div>

    <div class="mb-3">

        <label class="form-label">
            Deskripsi
        </label>

        <textarea name="deskripsi"
                  rows="5"
                  class="form-control">{{ $layanan->deskripsi }}</textarea>

    </div>

    <div class="mb-3">

        <label class="form-label">
            Gambar Lama
        </label>

        <br>

        @if($layanan->gambar)

            <img src="{{ asset('storage/'.$layanan->gambar) }}"
                 width="150"
                 class="rounded">

        @endif

    </div>

    <div class="mb-3">

        <label class="form-label">
            Ganti Gambar
        </label>

        <input type="file"
               name="gambar"
               class="form-control">

    </div>

    <button type="submit"
            class="btn btn-success">

        Update

    </button>

    <a href="/layanan"
       class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection