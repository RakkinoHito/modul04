@extends('layouts.app')

@section('content')
<div class="text-center mb-5">
    <h1 class="display-4">Selamat Datang di Perpustakaan</h1>
    <p class="lead">Katalog Buku Tersedia</p>
</div>

<div class="row">
    @forelse($books as $book)
    <div class="col-md-3 mb-4">
        <div class="card h-100 shadow-sm">
            @if($book->image)
                <img src="{{ asset('storage/' . $book->image) }}" class="card-img-top" alt="{{ $book->judul }}" style="height: 300px; object-fit: cover;">
            @else
                <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center text-white" style="height: 300px;">
                    Tidak ada gambar
                </div>
            @endif
            <div class="card-body">
                <h5 class="card-title">{{ $book->judul }}</h5>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center">
        <div class="alert alert-info">Belum ada buku yang tersedia saat ini.</div>
    </div>
    @endforelse
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $books->links() }}
</div>
@endsection