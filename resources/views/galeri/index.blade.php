@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <h2>Data Galeri</h2>

    <a href="/galeri/create"
       class="btn btn-primary">

        Tambah Galeri

    </a>

</div>

<div class="row">

    @foreach($galeris as $galeri)

    <div class="col-md-4 mb-4">

        <div class="card shadow h-100">

            <img src="{{ asset('storage/'.$galeri->gambar) }}"
                 class="card-img-top"
                 style="height:250px; object-fit:cover;">

            <div class="card-body">

                <h5>
                    {{ $galeri->judul }}
                </h5>

                <p>
                    {{ $galeri->deskripsi }}
                </p>

            </div>

            <div class="card-footer">

                <a href="/galeri/{{ $galeri->id }}/edit"
                   class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form action="/galeri/{{ $galeri->id }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger btn-sm">

                        Hapus

                    </button>

                </form>

            </div>

        </div>

    </div>

    @endforeach

</div>

@endsection