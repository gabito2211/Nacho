<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $artist?->displayName() ?? config('app.name') }}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-neutral-950 text-neutral-100 antialiased">
    <header class="border-b border-neutral-800">
        <div class="max-w-6xl mx-auto px-4 py-6 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold">{{ $artist?->displayName() ?? 'Artista' }}</h1>
                <p class="text-neutral-400">{{ $artist?->first_name }} {{ $artist?->last_name }}</p>
            </div>
            @auth <a href="{{ route('admin.singles.index') }}" class="text-sm text-amber-400">Admin</a> @endauth
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-10 space-y-12">
        <section class="grid md:grid-cols-2 gap-8 items-start">
            <div>
                @if($artist?->avatar_path)<img src="{{ \Illuminate\Support\Facades\Storage::url($artist->avatar_path) }}" class="w-full max-w-md rounded-xl object-cover shadow-lg">@endif
            </div>
            <div>
                <p class="uppercase tracking-widest text-amber-400 text-sm mb-2">Artista</p>
                <h2 class="text-4xl font-bold mb-4">{{ $artist?->displayName() }}</h2>
                <p class="text-neutral-300 whitespace-pre-line">{{ $artist?->description }}</p>
            </div>
        </section>

        <section>
            <h3 class="text-2xl font-semibold mb-4">Sobre mí</h3>
            <div class="bg-neutral-900 border border-neutral-800 rounded-xl p-6 text-neutral-300 whitespace-pre-line">{{ $artist?->about_me }}</div>
        </section>

        <section>
            <h3 class="text-2xl font-semibold mb-4">Fotos</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @forelse($artist?->photos ?? [] as $photo)
                    <figure class="bg-neutral-900 border border-neutral-800 rounded-lg overflow-hidden">
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($photo->path) }}" class="w-full h-48 object-cover" alt="{{ $photo->caption }}">
                        @if($photo->caption)<figcaption class="p-2 text-xs text-neutral-400">{{ $photo->caption }}</figcaption>@endif
                    </figure>
                @empty
                    <p class="text-neutral-500">Sin fotos aún.</p>
                @endforelse
            </div>
        </section>

        <section>
            <h3 class="text-2xl font-semibold mb-4">Sencillos</h3>
            <div class="space-y-4">
                @forelse($singles as $single)
                    <article class="bg-neutral-900 border border-neutral-800 rounded-xl p-4 md:p-5 grid md:grid-cols-[120px_1fr] gap-4">
                        <div>
                            @if($single->cover_path)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($single->cover_path) }}" class="w-full aspect-square object-cover rounded-lg" alt="portada">
                            @else
                                <div class="w-full aspect-square bg-neutral-800 rounded-lg flex items-center justify-center text-neutral-500">Sin portada</div>
                            @endif
                        </div>
                        <div>
                            <div class="flex flex-wrap gap-2 items-center mb-1">
                                <h4 class="text-xl font-semibold"><a href="{{ route('singles.show',$single) }}" class="hover:text-amber-400">{{ $single->title }}</a></h4>
                                @if($single->genre)<span class="text-xs px-2 py-1 rounded bg-neutral-800 text-neutral-300">{{ $single->genre }}</span>@endif
                            </div>
                            <p class="text-sm text-neutral-400 mb-2">{{ optional($single->released_at)->format('d/m/Y') }}</p>
                            <p class="text-neutral-300 mb-3 whitespace-pre-line">{{ $single->description }}</p>
                            <audio controls preload="none" class="w-full mb-3">
                                <source src="{{ \Illuminate\Support\Facades\Storage::url($single->audio_path) }}">
                            </audio>
                            <a href="{{ route('singles.download',$single) }}" class="inline-block px-4 py-2 bg-amber-500 text-black rounded font-medium text-sm hover:bg-amber-400">Descargar</a>
                        </div>
                    </article>
                @empty
                    <p class="text-neutral-500">Aún no hay sencillos publicados.</p>
                @endforelse
            </div>
        </section>
    </main>
</body>
</html>
