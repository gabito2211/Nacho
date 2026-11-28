@csrf
<div class="space-y-4">
    <div><x-input-label for="title" value="Título"/><x-text-input id="title" name="title" class="mt-1 block w-full" :value="old('title',$single->title ?? '')" required/></div>
    <div><x-input-label for="description" value="Descripción"/><textarea id="description" name="description" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description',$single->description ?? '') }}</textarea></div>
    <div class="grid md:grid-cols-2 gap-4">
        <div><x-input-label for="released_at" value="Fecha de publicación"/><x-text-input id="released_at" name="released_at" type="date" class="mt-1 block w-full" :value="old('released_at', isset($single)?optional($single->released_at)->format('Y-m-d'):'')"/></div>
        <div><x-input-label for="genre" value="Género"/><x-text-input id="genre" name="genre" class="mt-1 block w-full" :value="old('genre',$single->genre ?? '')"/></div>
    </div>
    <div class="grid md:grid-cols-2 gap-4">
        <div><x-input-label for="cover" value="Portada (pinta)"/><input id="cover" name="cover" type="file" accept="image/*" class="mt-1 block w-full"/>
            @if(!empty($single?->cover_path))<img src="{{ \Illuminate\Support\Facades\Storage::url($single->cover_path) }}" class="h-24 mt-2 rounded object-cover">@endif
        </div>
        <div><x-input-label for="audio" value="Audio (mp3/wav/m4a/aac, máx 20MB)"/><input id="audio" name="audio" type="file" accept="audio/*" class="mt-1 block w-full" {{ empty($single) ? 'required':'' }}/>
            @if(!empty($single?->audio_path))<div class="text-xs text-gray-500 mt-2">Actual: {{ $single->audio_original_name }}</div>@endif
        </div>
    </div>
    <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_published" value="1" {{ old('is_published', $single->is_published ?? false) ? 'checked':'' }} class="rounded border-gray-300"><span>Publicado</span></label>
    <div><x-primary-button>{{ $button }}</x-primary-button> <a href="{{ route('admin.singles.index') }}" class="ml-3 text-sm text-gray-600">Cancelar</a></div>
</div>
