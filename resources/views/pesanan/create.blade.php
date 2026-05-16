@extends('layouts.admin')

@section('content')

<h2 class="mb-4">
    Tambah Pesanan
</h2>

<form action="/pesanan"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">

        <label class="form-label">
            Pilih Layanan
        </label>

        <select name="layanan_id"
                class="form-control">

            @foreach($layanans as $layanan)

                <option value="{{ $layanan->id }}">

                    {{ $layanan->nama_layanan }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label class="form-label">
            Jumlah
        </label>

        <input type="number"
               name="jumlah"
               class="form-control">

    </div>

    <div class="mb-3">

        <label class="form-label">
            Ukuran
        </label>

        <input type="text"
               name="ukuran"
               class="form-control">

    </div>

    <div class="mb-3">

        <label class="form-label">
            Upload Desain
        </label>

        <input type="file"
               name="desain"
               class="form-control">

    </div>

    <div class="mb-3">

        <label class="form-label">
            Catatan
        </label>

        <textarea name="catatan"
                  rows="5"
                  class="form-control"></textarea>

    </div>

    <!-- Status -->

    <div class="mb-3">

        <label class="form-label">
            Status
        </label>

    <select name="status"
            class="form-control">

        <option value="Pending">
            Pending
         </option>

         <option value="Diproses">
            Diproses
        </option>

        <option value="Selesai">
            Selesai
        </option>

    </select>

    </div>

    <button type="submit"
            class="btn btn-primary">

        Simpan

    </button>

    <a href="/pesanan"
       class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection