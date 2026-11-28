<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $single->title }} - {{ $artist?->displayName() }}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-neutral-950 text-neutral-100 antialiased">
    <main class="max-w-4xl mx-auto px-4 py-10">
        <a href="{{ route('home') }}" class="text-amber-400 text-sm">&larr; Volver</a>
        <div class="mt-6 bg-neutral-900 border border-neutral-800 rounded-xl p-6">
            @if($single->cover_path)<img src="{{ \Illuminate\Support\Facades\Storage::url($single->cover_path) }}" class="w-full max-w-sm rounded-lg mb-6 object-cover">@endif
            <h1 class="text-4xl font-bold">{{ $single->title }}</h1>
            <p class="text-neutral-400 mt-1">{{ $artist?->displayName() }} @if($single->genre) · {{ $single->genre }} @endif @if($single->released_at) · {{ $single->released_at->format('d/m/Y') }} @endif</p>
            <p class="text-neutral-300 mt-4 whitespace-pre-line">{{ $single->description }}</p>
            <audio controls preload="metadata" class="w-full mt-6">
                <source src="{{ \Illuminate\Support\Facades\Storage::url($single->audio_path) }}">
            </audio>
            <div class="mt-4"><a href="{{ route('singles.download',$single) }}" class="inline-block px-5 py-2 bg-amber-500 text-black rounded font-medium hover:bg-amber-400">Descargar</a></div>
        </div>
    </main>
</body>
</html>
