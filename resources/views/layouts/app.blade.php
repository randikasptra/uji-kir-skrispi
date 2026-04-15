<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Uji KIR' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <nav class="bg-green-600 text-white p-4 flex justify-between">
        <h1 class="font-bold">Sistem Uji KIR</h1> testtt
        <div>
            <span>{{ auth()->user()->name ?? '' }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </nav>

    <div class="p-6">
        {{ $slot }}
    </div>

</body>

</html>