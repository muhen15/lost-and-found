
@extends('layouts.app')

@section('title', 'Ajukan Klaim Barang')

@section('content')
<div class="container" style="max-width: 850px; margin: 40px auto;">

    <h1>Ajukan Klaim Barang</h1>
    <p>Isi formulir berikut untuk mengajukan klaim kepemilikan barang.</p>

    <div class="card" style="background: white; padding: 25px; border-radius: 12px; margin-top: 20px;">

        <h2>Barang yang Dilaporkan Hilang</h2>
        <p><strong>Nama:</strong> {{ $lostItem->item_name }}</p>
        <p><strong>Warna:</strong> {{ $lostItem->color ?? '-' }}</p>
        <p><strong>Lokasi Hilang:</strong> {{ $lostItem->lost_location }}</p>

        <hr>

        <h2>Barang yang Ditemukan</h2>
        <p><strong>Nama:</strong> {{ $foundItem->item_name }}</p>
        <p><strong>Warna:</strong> {{ $foundItem->color ?? '-' }}</p>
        <p><strong>Lokasi Ditemukan:</strong> {{ $foundItem->found_location }}</p>

        <hr>

        <form action="{{ route('claims.store', [$lostItem->id, $foundItem->id]) }}" method="POST">
            @csrf

            <label for="proof_description">
                <strong>Alasan dan Bukti Kepemilikan</strong>
            </label>

            <textarea
                id="proof_description"
                name="proof_description"
                rows="5"
                required
                minlength="10"
                maxlength="2000"
                style="display: block; width: 100%; box-sizing: border-box; padding: 12px; margin: 10px 0;"
                placeholder="Jelaskan ciri khusus barang dan bukti bahwa barang tersebut milik kamu..."
            >{{ old('proof_description') }}</textarea>

            @error('proof_description')
                <p style="color: red;">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; cursor: pointer;">
                Kirim Pengajuan Klaim
            </button>
        </form>

    </div>
</div>
@endsection
