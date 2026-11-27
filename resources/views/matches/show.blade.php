@extends('layouts.app')

@section('title', 'Barang yang Cocok')

@section('content')

<div class="container">

    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <h1>Barang yang Mungkin Cocok</h1>
            <p>
                Hasil pencarian barang ditemukan yang memiliki
                informasi serupa dengan laporan barang hilang.
            </p>
        </div>

        <a href="{{ route('lost-items.index') }}"
           class="btn btn-primary">
            ← Kembali
        </a>
    </div>


    {{-- DATA BARANG HILANG --}}
    <div class="match-source">

        <h2>Barang yang Dilaporkan Hilang</h2>

        <div class="source-content">

            {{-- FOTO BARANG HILANG --}}
            <div class="source-image">

                @if($lostItem->photo)

                    <img
                        src="{{ asset('storage/' . $lostItem->photo) }}"
                        alt="{{ $lostItem->item_name }}"
                    >

                @else

                    <div class="no-image">
                        📦
                    </div>

                @endif

            </div>


            {{-- INFORMASI --}}
            <div class="source-info">

                <h2>{{ $lostItem->item_name }}</h2>

                <p>
                    <strong>Kategori:</strong>
                    {{ $lostItem->category->name ?? '-' }}
                </p>

                <p>
                    <strong>Warna:</strong>
                    {{ $lostItem->color ?? '-' }}
                </p>

                <p>
                    <strong>Lokasi Hilang:</strong>
                    {{ $lostItem->lost_location }}
                </p>

                <p>
                    <strong>Tanggal Hilang:</strong>
                    {{ \Carbon\Carbon::parse($lostItem->lost_date)->format('d-m-Y') }}
                </p>

            </div>

        </div>

    </div>


    {{-- HASIL PENCARIAN --}}
    <div class="result-header">

        <div>
            <h2>Hasil Pencocokan</h2>

            <p>
                Sistem menemukan
                <strong>{{ count($matches) }}</strong>
                barang yang memiliki informasi serupa.
            </p>
        </div>

    </div>


    @if(count($matches) > 0)

        <div class="grid">

            @foreach($matches as $match)

                @php
                    $item = $match['item'];
                    $score = $match['score'];
                @endphp


                <div class="card match-card">

                    {{-- FOTO --}}
                    <div class="item-image">

                        @if($item->photo)

                            <img
                                src="{{ asset('storage/' . $item->photo) }}"
                                alt="{{ $item->item_name }}"
                            >

                        @else

                            <div class="no-image">
                                📦
                            </div>

                        @endif

                    </div>


                    {{-- SKOR --}}
                    <div class="match-score">
                        Kecocokan {{ $score }}%
                    </div>


                    {{-- NAMA --}}
                    <h2>
                        {{ $item->item_name }}
                    </h2>


                    <p>
                        <span class="label">
                            Kategori:
                        </span>

                        {{ $item->category->name ?? '-' }}
                    </p>


                    <p>
                        <span class="label">
                            Deskripsi:
                        </span>

                        {{ $item->description ?? '-' }}
                    </p>


                    <p>
                        <span class="label">
                            Warna:
                        </span>

                        {{ $item->color ?? '-' }}
                    </p>


                    <p>
                        <span class="label">
                            Lokasi Ditemukan:
                        </span>

                        {{ $item->found_location }}
                    </p>


                    <p>
                        <span class="label">
                            Tanggal Ditemukan:
                        </span>

                        {{ \Carbon\Carbon::parse($item->found_date)->format('d-m-Y') }}
                    </p>


                    <p>
                        <span class="label">
                            Status:
                        </span>

                        {{ ucfirst($item->status) }}
                    </p>



            {{-- TOMBOL KLAIM --}}
            <a
                href="{{ route('claims.create', [$lostItem->id, $item->id]) }}"
                class="btn btn-primary claim-button"
                style="display: block; text-align: center; text-decoration: none;"
            >
                Ajukan Klaim
            </a>

                </div>

            @endforeach

        </div>


    @else

        <div class="empty">

            <div class="empty-icon">
                🔎
            </div>

            <h2>Belum Ada Barang yang Cocok</h2>

            <p>
                Sistem belum menemukan barang ditemukan
                yang memiliki informasi serupa.
            </p>

            <a href="{{ route('found-items.index') }}"
               class="btn btn-primary">
                Lihat Semua Barang Ditemukan
            </a>

        </div>

    @endif

</div>

@endsection