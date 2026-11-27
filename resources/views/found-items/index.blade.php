@extends('layouts.app')

@section('title', 'Barang Ditemukan')

@section('content')

<div class="container">

    <div class="page-header">
        <div>
            <h1>Barang Ditemukan</h1>
            <p>Daftar barang yang telah ditemukan.</p>
        </div>

        <a
            href="{{ route('found-items.create') }}"
            class="btn btn-success"
        >
            Lapor Barang Ditemukan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($foundItems->count())

        <div class="item-grid">

            @foreach($foundItems as $item)

                <div class="item-card">

                    <div class="item-image">

                        @if($item->photo)

                            <img
                                src="{{ asset('storage/' . $item->photo) }}"
                                alt="{{ $item->item_name }}"
                            >

                        @else

                            <div class="no-image">
                                <span>📦</span>
                                <small>Belum ada foto</small>
                            </div>

                        @endif

                    </div>

                    <div class="item-content">

                        <span class="status-badge found">
                            {{ ucfirst($item->status) }}
                        </span>

                        <h2>{{ $item->item_name }}</h2>

                        <div class="category">
                            {{ $item->category->name ?? 'Tanpa kategori' }}
                        </div>

                        <div class="item-info">

                            <p>
                                <strong>Warna</strong>
                                {{ $item->color ?? '-' }}
                            </p>

                            <p>
                                <strong>Lokasi Ditemukan</strong>
                                {{ $item->found_location }}
                            </p>

                            <p>
                                <strong>Tanggal</strong>
                                {{ $item->found_date->format('d-m-Y') }}
                            </p>

                        </div>

                        @if($item->description)
                            <p class="description">
                                {{ $item->description }}
                            </p>
                        @endif

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty">
            <div class="empty-icon">📦</div>

            <h2>Belum ada barang ditemukan</h2>

            <p>Belum ada laporan barang ditemukan.</p>
        </div>

    @endif

</div>

@endsection