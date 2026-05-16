@extends('layouts.admin')

@section('content')

<h2 class="mb-4">
    Edit Pesanan
</h2>

<form action="/pesanan/{{ $pesanan->id }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <!-- Layanan -->
    <div class="mb-3">

        <label class="form-label">
            Layanan
        </label>

        <select name="layanan_id"
                class="form-control">

            @foreach($layanans as $layanan)

                <option value="{{ $layanan->id }}"
                    {{ $pesanan->layanan_id == $layanan->id ? 'selected' : '' }}>

                    {{ $layanan->nama_layanan }}

                </option>

            @endforeach

        </select>

    </div>

    <!-- Jumlah -->
    <div class="mb-3">

        <label class="form-label">
            Jumlah
        </label>

        <input type="number"
               name="jumlah"
               value="{{ $pesanan->jumlah }}"
               class="form-control">

    </div>

    <!-- Ukuran -->
    <div class="mb-3">

        <label class="form-label">
            Ukuran
        </label>

        <input type="text"
               name="ukuran"
               value="{{ $pesanan->ukuran }}"
               class="form-control">

    </div>

    <!-- Status -->
    <div class="mb-3">

        <label class="form-label">
            Status
        </label>

        <select name="status"
                class="form-control">

            <option value="Pending"
                {{ $pesanan->status == 'Pending' ? 'selected' : '' }}>

                Pending

            </option>

            <option value="Diproses"
                {{ $pesanan->status == 'Diproses' ? 'selected' : '' }}>

                Diproses

            </option>

            <option value="Selesai"
                {{ $pesanan->status == 'Selesai' ? 'selected' : '' }}>

                Selesai

            </option>

        </select>

    </div>

    <!-- Desain Lama -->
    <div class="mb-3">

        <label class="form-label">
            Desain Lama
        </label>

        <br>

        @if($pesanan->desain)

            <a href="{{ asset('storage/'.$pesanan->desain) }}"
               target="_blank"
               class="btn btn-info btn-sm">

                Lihat File

            </a>

        @endif

    </div>

    <!-- Ganti Desain -->
    <div class="mb-3">

        <label class="form-label">
            Ganti Desain
        </label>

        <input type="file"
               name="desain"
               class="form-control">

    </div>

    <!-- Catatan -->
    <div class="mb-3">

        <label class="form-label">
            Catatan
        </label>

        <textarea name="catatan"
                  rows="5"
                  class="form-control">{{ $pesanan->catatan }}</textarea>

    </div>

    <!-- Tombol -->
    <button type="submit"
            class="btn btn-success">

        Update

    </button>

    <a href="/pesanan"
       class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection