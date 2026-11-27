@extends('layouts.app')

@section('title', 'Barang Hilang')

@section('content')

<div class="container">

    {{-- HEADER --}}
    <div class="page-header">

        <div>
            <h1>Barang Hilang</h1>
            <p>Daftar barang yang dilaporkan hilang.</p>
        </div>

        <a
            href="{{ route('lost-items.create') }}"
            class="btn btn-primary"
        >
            Lapor Barang Hilang
        </a>

    </div>


    {{-- PESAN BERHASIL --}}
    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif


    {{-- DATA BARANG --}}
    @if($lostItems->count())

        <div class="item-grid">

            @foreach($lostItems as $item)

                <div class="item-card">

                    {{-- FOTO BARANG --}}
                    <div class="item-image">

                        @if($item->photo)

                            <img
                                src="{{ asset('storage/' . $item->photo) }}"
                                alt="{{ $item->item_name }}"
                            >

                        @else

                            <div class="no-image">

                                <span>📦</span>

                                <small>
                                    Belum ada foto
                                </small>

                            </div>

                        @endif

                    </div>


                    {{-- INFORMASI BARANG --}}
                    <div class="item-content">

                        {{-- STATUS --}}
                        <span class="status-badge">
                            {{ ucfirst($item->status) }}
                        </span>


                        {{-- NAMA --}}
                        <h2>
                            {{ $item->item_name }}
                        </h2>


                        {{-- KATEGORI --}}
                        <div class="category">
                            {{ $item->category->name ?? 'Tanpa kategori' }}
                        </div>


                        {{-- DETAIL --}}
                        <div class="item-info">

                            <p>
                                <strong>Warna</strong>
                                {{ $item->color ?? '-' }}
                            </p>

                            <p>
                                <strong>Lokasi Hilang</strong>
                                {{ $item->lost_location }}
                            </p>

                            <p>
                                <strong>Tanggal</strong>

                                {{ \Carbon\Carbon::parse($item->lost_date)->format('d-m-Y') }}

                            </p>

                        </div>


                        {{-- DESKRIPSI --}}
                        @if($item->description)

                            <p class="description">
                                {{ $item->description }}
                            </p>

                        @endif


                        {{-- TOMBOL PENCARIAN --}}
                        <a
                            href="{{ route('lost-items.matches', $item->id) }}"
                            class="btn btn-primary match-button"
                        >
                            🔎 Cari Barang yang Cocok
                        </a>

                    </div>

                </div>

            @endforeach

        </div>


    {{-- JIKA BELUM ADA DATA --}}

    @else

        <div class="empty">

            <div class="empty-icon">
                🔎
            </div>

            <h2>
                Belum ada barang hilang
            </h2>

            <p>
                Belum ada laporan barang hilang.
            </p>

            <a
                href="{{ route('lost-items.create') }}"
                class="btn btn-primary"
            >
                + Lapor Barang Hilang
            </a>

        </div>

    @endif

</div>

@endsection