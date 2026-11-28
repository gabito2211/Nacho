<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Perfil del artista</h2></x-slot>
    <div class="py-8"><div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if (session('status')) <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div> @endif
        @if ($errors->any()) <div class="p-3 bg-red-100 text-red-800 rounded"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div> @endif
        <div class="bg-white p-6 shadow sm:rounded-lg">
            <form method="POST" action="{{ route('admin.artist.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf @method('PUT')
                <div class="grid md:grid-cols-2 gap-4">
                    <div><x-input-label for="first_name" value="Nombre"/><x-text-input id="first_name" name="first_name" class="mt-1 block w-full" :value="old('first_name',$artist->first_name)" required/></div>
                    <div><x-input-label for="last_name" value="Apellidos"/><x-text-input id="last_name" name="last_name" class="mt-1 block w-full" :value="old('last_name',$artist->last_name)" required/></div>
                </div>
                <div><x-input-label for="alias" value="Alias"/><x-text-input id="alias" name="alias" class="mt-1 block w-full" :value="old('alias',$artist->alias)"/></div>
                <div><x-input-label for="description" value="Descripción del trabajo"/><textarea id="description" name="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description',$artist->description) }}</textarea></div>
                <div><x-input-label for="about_me" value="Sobre mí"/><textarea id="about_me" name="about_me" rows="5" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('about_me',$artist->about_me) }}</textarea></div>
                <div class="grid md:grid-cols-2 gap-4">
                    <div><x-input-label for="avatar" value="Foto/avatar"/><input id="avatar" name="avatar" type="file" accept="image/*" class="mt-1 block w-full"/></div>
                    <div><x-input-label for="cover" value="Portada"/><input id="cover" name="cover" type="file" accept="image/*" class="mt-1 block w-full"/></div>
                </div>
                <x-primary-button>Guardar perfil</x-primary-button>
            </form>
        </div>

        <div class="bg-white p-6 shadow sm:rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Fotos</h3>
            <form method="POST" action="{{ route('admin.photos.store') }}" enctype="multipart/form-data" class="flex flex-col md:flex-row gap-3 mb-6">
                @csrf
                <input name="photo" type="file" accept="image/*" required class="block w-full"/>
                <x-text-input name="caption" placeholder="Descripción (opcional)" class="block w-full"/>
                <x-primary-button>Subir</x-primary-button>
            </form>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($artist->photos as $photo)
                    <div class="border rounded p-2">
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($photo->path) }}" alt="foto" class="w-full h-32 object-cover rounded">
                        <div class="text-xs text-gray-600 mt-1">{{ $photo->caption }}</div>
                        <form method="POST" action="{{ route('admin.photos.destroy',$photo) }}" class="mt-2" onsubmit="return confirm('¿Eliminar foto?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 text-sm">Eliminar</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div></div>
</x-app-layout>
