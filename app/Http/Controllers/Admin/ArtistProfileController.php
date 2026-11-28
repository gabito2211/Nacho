<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArtistProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArtistProfileController extends Controller
{
    public function edit()
    {
        $artist = ArtistProfile::query()->with('photos')->firstOrFail();
        return view('admin.artist.edit', compact('artist'));
    }

    public function update(Request $request)
    {
        $artist = ArtistProfile::query()->firstOrFail();
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'alias' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'about_me' => ['nullable', 'string'],
            'avatar' => ['nullable', 'image', 'max:5120'],
            'cover' => ['nullable', 'image', 'max:5120'],
        ]);
        $disk = config('filesystems.default');
        foreach (['avatar' => 'avatar_path', 'cover' => 'cover_path'] as $input => $column) {
            if ($request->hasFile($input)) {
                if ($artist->$column) Storage::disk($disk)->delete($artist->$column);
                $data[$column] = $request->file($input)->store('artist', $disk);
            }
        }
        unset($data['avatar'], $data['cover']);
        $artist->update($data);
        return back()->with('status', 'Perfil actualizado.');
    }
}
