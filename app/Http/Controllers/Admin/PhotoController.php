<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArtistProfile;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function store(Request $request)
    {
        $artist = ArtistProfile::query()->firstOrFail();
        $data = $request->validate([
            'photo' => ['required', 'image', 'max:5120'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);
        $disk = config('filesystems.default');
        $artist->photos()->create([
            'path' => $request->file('photo')->store('photos', $disk),
            'caption' => $data['caption'] ?? null,
            'sort_order' => ($artist->photos()->max('sort_order') ?? 0) + 1,
        ]);
        return back()->with('status', 'Foto subida.');
    }

    public function destroy(Photo $photo)
    {
        $disk = config('filesystems.default');
        if ($photo->path) Storage::disk($disk)->delete($photo->path);
        $photo->delete();
        return back()->with('status', 'Foto eliminada.');
    }
}
