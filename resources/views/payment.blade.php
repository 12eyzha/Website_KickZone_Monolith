<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran Event | KickZone</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
        }

        h2 {
            margin-top: 0;
            color: #0f172a;
        }

        .event-info p {
            margin: 6px 0;
            color: #334155;
        }

        .price {
            font-size: 28px;
            font-weight: bold;
            color: #2563eb;
            margin: 15px 0;
        }

        .bank-box {
            border: 1px dashed #cbd5e1;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            background: #f8fafc;
        }

        .bank-box strong {
            color: #0f172a;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: .2s;
        }

        button:hover {
            background: #1e40af;
        }

        .note {
            font-size: 13px;
            color: #64748b;
            margin-top: 10px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="container">

    {{-- LEFT --}}
    <div class="card event-info">
        <h2>Detail Event</h2>

        <p><strong>Nama Event:</strong> {{ $event->title }}</p>
        <p><strong>Tanggal:</strong> {{ $event->formatted_date }}</p>
        <p><strong>Lokasi:</strong> {{ $event->location }}</p>

        <div class="price">
            Rp {{ number_format($event->price, 0, ',', '.') }}
        </div>

        <p class="note">
            Dengan melanjutkan pembayaran, kamu menyetujui syarat & ketentuan KickZone.
        </p>
    </div>

    {{-- RIGHT --}}
    <div class="card">
        <h2>Pembayaran</h2>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <div class="bank-box">
            <p><strong>Transfer Bank</strong></p>
            <p>Bank BCA</p>
            <p>No. Rekening: <strong>1234567890</strong></p>
            <p>a.n KickZone Official</p>
        </div>

        <div class="bank-box">
            <p><strong>E-Wallet</strong></p>
            <p>DANA / OVO / GoPay</p>
            <p>No: <strong>0812-3456-7890</strong></p>
        </div>

        {{-- ⬇️ ROUTE DIPERBAIKI --}}
        <form method="POST" action="{{ route('event.pay', $event->id) }}">
            @csrf
            <button type="submit">Saya Sudah Membayar</button>
        </form>

        <p class="note">
            Admin akan memverifikasi pembayaran maksimal 1x24 jam.
        </p>
    </div>

</div>

</body>
</html>
