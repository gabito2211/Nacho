<?php

namespace App\Http\Controllers;

use App\Models\ArtistProfile;
use App\Models\Single;
use Illuminate\Support\Facades\Storage;

class PublicController extends Controller
{
    public function home()
    {
        $artist = ArtistProfile::query()->with('photos')->first();
        $singles = Single::published()->latest('released_at')->latest()->get();
        return view('public.home', compact('artist', 'singles'));
    }

    public function showSingle(Single $single)
    {
        abort_unless($single->is_published, 404);
        $artist = ArtistProfile::query()->first();
        return view('public.single', compact('artist', 'single'));
    }

    public function downloadSingle(Single $single)
    {
        abort_unless($single->is_published, 404);
        $disk = Storage::disk(config('filesystems.default'));
        abort_unless($single->audio_path && $disk->exists($single->audio_path), 404);
        $name = $single->audio_original_name ?: ($single->slug . '.mp3');
        return $disk->download($single->audio_path, $name);
    }
}
