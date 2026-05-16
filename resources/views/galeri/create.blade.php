@extends('layouts.admin')

@section('content')

<h2 class="mb-4">
    Tambah Galeri
</h2>

<form action="/galeri"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">

        <label class="form-label">
            Judul
        </label>

        <input type="text"
               name="judul"
               class="form-control">

    </div>

    <!-- Kategori -->
    <div class="mb-3">

        <label class="form-label">
            Kategori
        </label>

        <select name="kategori"
                class="form-control">

            <option value="Jersey">
                Jersey
            </option>

            <option value="Sablon">
                Sablon
            </option>

            <option value="Bordir">
                Bordir
            </option>

        </select>

    </div>

    <div class="mb-3">

        <label class="form-label">
            Upload Gambar
        </label>

        <input type="file"
               name="gambar"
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

    <button type="submit"
            class="btn btn-primary">

        Simpan

    </button>

    <a href="/galeri"
       class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection