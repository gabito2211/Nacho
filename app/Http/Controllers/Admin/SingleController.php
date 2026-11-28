<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Single;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SingleController extends Controller
{
    public function index()
    {
        $singles = Single::query()->latest('released_at')->latest()->get();
        return view('admin.singles.index', compact('singles'));
    }

    public function create()
    {
        return view('admin.singles.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $disk = config('filesystems.default');
        $data['slug'] = Single::makeSlug($data['title']);
        $data['audio_path'] = $request->file('audio')->store('singles/audio', $disk);
        $data['audio_original_name'] = $request->file('audio')->getClientOriginalName();
        if ($request->hasFile('cover')) $data['cover_path'] = $request->file('cover')->store('singles/covers', $disk);
        $data['is_published'] = $request->boolean('is_published');
        Single::create($data);
        return redirect()->route('admin.singles.index')->with('status', 'Sencillo creado.');
    }

    public function edit(Single $single)
    {
        return view('admin.singles.edit', compact('single'));
    }

    public function update(Request $request, Single $single)
    {
        $data = $this->validated($request, $single, false);
        $disk = config('filesystems.default');
        if ($request->hasFile('audio')) {
            if ($single->audio_path) Storage::disk($disk)->delete($single->audio_path);
            $data['audio_path'] = $request->file('audio')->store('singles/audio', $disk);
            $data['audio_original_name'] = $request->file('audio')->getClientOriginalName();
        }
        if ($request->hasFile('cover')) {
            if ($single->cover_path) Storage::disk($disk)->delete($single->cover_path);
            $data['cover_path'] = $request->file('cover')->store('singles/covers', $disk);
        }
        $data['is_published'] = $request->boolean('is_published');
        $single->update($data);
        return redirect()->route('admin.singles.index')->with('status', 'Sencillo actualizado.');
    }

    public function destroy(Single $single)
    {
        $disk = config('filesystems.default');
        if ($single->audio_path) Storage::disk($disk)->delete($single->audio_path);
        if ($single->cover_path) Storage::disk($disk)->delete($single->cover_path);
        $single->delete();
        return back()->with('status', 'Sencillo eliminado.');
    }

    private function validated(Request $request, ?Single $single = null, bool $audioRequired = true): array
    {
        $audioRules = [$audioRequired ? 'required' : 'nullable', 'file', 'mimetypes:audio/mpeg,audio/mp3,audio/wav,audio/x-wav,audio/mp4,audio/aac,audio/x-m4a', 'max:20480'];
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'released_at' => ['nullable', 'date'],
            'genre' => ['nullable', 'string', 'max:100'],
            'cover' => ['nullable', 'image', 'max:5120'],
            'audio' => $audioRules,
            'is_published' => ['nullable', 'boolean'],
        ]);
    }
}
