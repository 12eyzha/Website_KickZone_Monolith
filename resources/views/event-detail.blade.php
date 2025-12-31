<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $event->title }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background: #f9fafb;
        }

        .event-box {
            background: white;
            padding: 25px;
            max-width: 600px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0,0,0,.1);
        }

        .btn {
            padding: 10px 16px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-secondary {
            background: #9ca3af;
            color: white;
        }

        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>

<div class="event-box">

    <h2>{{ $event->title }}</h2>
    <p>{{ $event->description }}</p>

    <p>
        <strong>Tanggal:</strong> {{ $event->event_date }} <br>
        <strong>Peserta:</strong>
        {{ $event->participant_count }} / {{ $event->max_participants }}
    </p>

    {{-- FLASH MESSAGE --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- LOGIC DAFTAR --}}
    @if ($event->participant_count >= $event->max_participants)

        <button class="btn btn-secondary" disabled>
            Event Penuh
        </button>

    @else

        @auth
            {{-- Arahkan ke halaman pembayaran --}}
            <form action="{{ route('event.payment', $event->id) }}" method="GET">
                <button type="submit" class="btn btn-primary">
                    Daftar & Bayar
                </button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}" class="btn btn-warning">
                Login untuk Daftar
            </a>
        @endguest

    @endif

</div>

</body>
</html>
