@extends('layouts.admin')

@section('content')

<h2 class="mb-4">
    Edit Galeri
</h2>

<form action="/galeri/{{ $galeri->id }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label class="form-label">
            Judul
        </label>

        <input type="text"
               name="judul"
               value="{{ $galeri->judul }}"
               class="form-control">

    </div>

    <div class="mb-3">

        <label class="form-label">
            Gambar Lama
        </label>

        <br>

        <img src="{{ asset('storage/'.$galeri->gambar) }}"
             width="200"
             class="rounded shadow">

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

    <a href="/galeri"
       class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection