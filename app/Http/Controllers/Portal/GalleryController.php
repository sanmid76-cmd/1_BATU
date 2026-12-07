<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::with('uploader')->orderByDesc('event_date')->get();
        return view('portal.galleries.index', compact('galleries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:80',
            'description' => 'nullable|string|max:600',
            'event_date' => 'nullable|date',
            'preset_image' => 'nullable|string',
            'image' => 'nullable|image|max:3072',
        ]);

        $imagePath = $request->input('preset_image') ?: 'images/gallery-1.svg';
        if ($request->hasFile('image')) {
            $uploadDir = public_path('uploads/gallery');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $fileName = time() . '_' . Str::slug(pathinfo($request->file('image')->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($uploadDir, $fileName);
            $imagePath = 'uploads/gallery/' . $fileName;
        }

        $item = Gallery::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'event_date' => $validated['event_date'] ?? now()->toDateString(),
            'image_path' => $imagePath,
            'is_published' => true,
            'uploaded_by' => Auth::id(),
        ]);

        AuditLog::record(Auth::id(), 'CREATE_GALLERY', 'Gallery', $item->id, "Menambahkan dokumentasi galeri: {$item->title}", $request->ip());

        return back()->with('success', 'Dokumentasi galeri berhasil ditambahkan.');
    }

    public function destroy(Request $request, Gallery $gallery)
    {
        $title = $gallery->title;
        $gallery->delete();
        AuditLog::record(Auth::id(), 'DELETE_GALLERY', 'Gallery', null, "Menghapus dokumentasi galeri: {$title}", $request->ip());

        return back()->with('success', 'Dokumentasi galeri berhasil dihapus.');
    }
}
