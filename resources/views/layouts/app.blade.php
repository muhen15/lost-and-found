<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Lost & Found')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #1f2937;
        }

        nav {
            background: #2563eb;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .brand {
            font-size: 24px;
            font-weight: bold;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
            font-weight: 600;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .container {
            width: 86%;
            max-width: 1200px;
            margin: 40px auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0;
            color: #172554;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-success {
            background: #16a34a;
            color: white;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
        }

        .card h2 {
            margin-top: 0;
            color: #1e3a8a;
        }

        .label {
            font-weight: bold;
            color: #475569;
        }

        .empty {
            background: white;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            color: #64748b;
        }

        form {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        footer {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }
        /* =========================
   ITEM CARD
   ========================= */

.item-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}

.item-card {
    background: #ffffff;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #e5e7eb;
    box-shadow: 0 5px 18px rgba(0, 0, 0, 0.07);
    transition: 0.25s ease;
}

.item-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.11);
}

.item-image {
    width: 100%;
    height: 230px;
    background: #f1f5f9;
    overflow: hidden;
}

.item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.no-image {
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
}

.no-image span {
    font-size: 48px;
    margin-bottom: 8px;
}

.item-content {
    padding: 20px;
}

.item-content h2 {
    margin: 12px 0 6px;
    font-size: 21px;
    color: #172554;
}

.category {
    color: #2563eb;
    font-weight: 600;
    margin-bottom: 15px;
}

.item-info {
    border-top: 1px solid #e5e7eb;
    padding-top: 10px;
}

.item-info p {
    margin: 9px 0;
    color: #64748b;
}

.item-info strong {
    display: block;
    color: #334155;
    font-size: 13px;
    margin-bottom: 2px;
}

.description {
    margin-top: 15px;
    padding-top: 12px;
    border-top: 1px solid #e5e7eb;
    color: #64748b;
    line-height: 1.5;
}

.status-badge {
    display: inline-block;
    background: #dbeafe;
    color: #1d4ed8;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.status-badge.found {
    background: #dcfce7;
    color: #15803d;
}

.alert {
    padding: 15px 18px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.alert-success {
    background: #dcfce7;
    color: #166534;
}

.alert-error {
    background: #fee2e2;
    color: #991b1b;
}

.alert ul {
    margin: 8px 0 0;
}

.empty {
    background: white;
    padding: 60px 30px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 5px 18px rgba(0, 0, 0, 0.06);
}

.empty-icon {
    font-size: 50px;
    margin-bottom: 10px;
}


/* RESPONSIVE */

@media (max-width: 900px) {
    .item-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .item-grid {
        grid-template-columns: 1fr;
    }

    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
}
.match-source {
    background: white;
    border-radius: 16px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, .06);
}

.match-source h2 {
    margin-top: 0;
    color: #172554;
}

.source-content {
    display: flex;
    gap: 25px;
    align-items: center;
}

.source-image {
    width: 180px;
    height: 150px;
    flex-shrink: 0;
}

.source-image img,
.item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 12px;
}

.source-info h2 {
    margin-bottom: 15px;
}

.result-header {
    margin-bottom: 20px;
}

.result-header h2 {
    color: #172554;
    margin-bottom: 5px;
}

.result-header p {
    color: #64748b;
}

.item-image {
    width: 100%;
    height: 220px;
    margin-bottom: 18px;
}

.no-image {
    width: 100%;
    height: 100%;
    background: #f1f5f9;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 55px;
}

.match-score {
    display: inline-block;
    padding: 7px 13px;
    margin-bottom: 12px;
    border-radius: 20px;
    background: #dcfce7;
    color: #15803d;
    font-size: 13px;
    font-weight: bold;
}

.match-card h2 {
    margin-bottom: 15px;
}

.claim-button {
    width: 100%;
    margin-top: 15px;
}

.empty-icon {
    font-size: 50px;
    margin-bottom: 10px;
}

@media (max-width: 700px) {

    .source-content {
        flex-direction: column;
        align-items: flex-start;
    }

    .source-image {
        width: 100%;
        height: 220px;
    }

}
.match-button {
    display: block;
    width: 100%;
    text-align: center;
    margin-top: 18px;
    text-decoration: none;
}

.match-button:hover {
    text-decoration: none;
}

    </style>
</head>

<body>

<nav>
    <div class="brand">🔎 Lost & Found</div>

    <div>
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ route('lost-items.index') }}">Barang Hilang</a>
        <a href="{{ route('found-items.index') }}">Barang Ditemukan</a>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer>
    Sistem Informasi Pengarsipan dan Pencocokan Data Barang Hilang
</footer>

</body>
</html>