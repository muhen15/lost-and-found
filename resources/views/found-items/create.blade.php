@extends('layouts.app')

@section('title', 'Lapor Barang Ditemukan')

@section('content')

<div class="container">

    <div class="page-header">
        <div>
            <h1>Lapor Barang Ditemukan</h1>
            <p>Lengkapi informasi barang yang ditemukan.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Data belum benar:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('found-items.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        <div class="form-group">
            <label>Nama Barang</label>

            <input
                type="text"
                name="item_name"
                value="{{ old('item_name') }}"
                placeholder="Contoh: Laptop ASUS"
                required
            >
        </div>

        <div class="form-group">
            <label>Kategori</label>

            <select name="category_id" required>
                <option value="">-- Pilih Kategori --</option>

                @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>

            <textarea
                name="description"
                placeholder="Jelaskan ciri-ciri barang..."
            >{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label>Warna</label>

            <input
                type="text"
                name="color"
                value="{{ old('color') }}"
                placeholder="Contoh: Silver"
            >
        </div>

        <div class="form-group">
            <label>Lokasi Ditemukan</label>

            <input
                type="text"
                name="found_location"
                value="{{ old('found_location') }}"
                placeholder="Contoh: Gedung Fakultas"
                required
            >
        </div>

        <div class="form-group">
            <label>Tanggal Ditemukan</label>

            <input
                type="date"
                name="found_date"
                value="{{ old('found_date') }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Foto Barang</label>

            <input
                type="file"
                name="photo"
                accept="image/jpeg,image/png,image/webp"
            >

            <small>
                JPG, PNG, WEBP — maksimal 2 MB.
            </small>
        </div>

        <button type="submit" class="btn btn-success">
            Simpan Laporan
        </button>

        <a
            href="{{ route('found-items.index') }}"
            class="btn btn-secondary"
        >
            Kembali
        </a>

    </form>

</div>

@endsection