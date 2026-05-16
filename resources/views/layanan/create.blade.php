@extends('layouts.admin')

@section('content')

<h2 class="mb-4">
    Tambah Layanan
</h2>

<form action="/layanan"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">

        <label class="form-label">
            Nama Layanan
        </label>

        <input type="text"
               name="nama_layanan"
               class="form-control">

    </div>

    <div class="mb-3">

        <label class="form-label">
            Harga
        </label>

        <input type="number"
               name="harga"
               class="form-control">

    </div>

    <div class="mb-3">

        <label class="form-label">
            Deskripsi
        </label>

        <textarea name="deskripsi"
                  rows="5"
                  class="form-control"></textarea>

    </div>

    <div class="mb-3">

        <label class="form-label">
            Gambar
        </label>

        <input type="file"
               name="gambar"
               class="form-control">

    </div>

    <button type="submit"
            class="btn btn-primary">

        Simpan

    </button>

    <a href="/layanan"
       class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection