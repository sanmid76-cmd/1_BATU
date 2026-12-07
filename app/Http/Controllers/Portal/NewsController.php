<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with('author')->orderByDesc('created_at')->get();
        return view('portal.news.index', compact('news'));
    }

    public function create()
    {
        return view('portal.news.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:80',
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'preset_image' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'source_name' => 'nullable|string|max:120',
            'source_url' => 'nullable|url|max:255',
            'is_published' => 'nullable|boolean',
        ]);

        $imagePath = $request->input('preset_image') ?: 'images/news-1.svg';
        if ($request->hasFile('image')) {
            $uploadDir = public_path('uploads/news');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $fileName = time() . '_' . Str::slug(pathinfo($request->file('image')->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($uploadDir, $fileName);
            $imagePath = 'uploads/news/' . $fileName;
        }

        $slug = Str::slug($validated['title']);
        if (News::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $isPublished = $request->boolean('is_published', true);

        $item = News::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
            'author_id' => Auth::id(),
            'source_name' => $validated['source_name'] ?? null,
            'source_url' => $validated['source_url'] ?? null,
        ]);

        AuditLog::record(Auth::id(), 'CREATE_NEWS', 'News', $item->id, "Menerbitkan berita: {$item->title}", $request->ip());

        return redirect()->route('portal.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news)
    {
        return view('portal.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:80',
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'preset_image' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'source_name' => 'nullable|string|max:120',
            'source_url' => 'nullable|url|max:255',
            'is_published' => 'nullable|boolean',
        ]);

        $imagePath = $news->image_path;
        if ($request->filled('preset_image')) {
            $imagePath = $request->input('preset_image');
        }
        if ($request->hasFile('image')) {
            $uploadDir = public_path('uploads/news');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $fileName = time() . '_' . Str::slug(pathinfo($request->file('image')->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($uploadDir, $fileName);
            $imagePath = 'uploads/news/' . $fileName;
        }

        $isPublished = $request->boolean('is_published');

        $news->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($news->published_at ?? now()) : null,
            'source_name' => $validated['source_name'] ?? null,
            'source_url' => $validated['source_url'] ?? null,
        ]);

        AuditLog::record(Auth::id(), 'UPDATE_NEWS', 'News', $news->id, "Memperbarui berita: {$news->title}", $request->ip());

        return redirect()->route('portal.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Request $request, News $news)
    {
        $title = $news->title;
        $news->delete();
        AuditLog::record(Auth::id(), 'DELETE_NEWS', 'News', null, "Menghapus berita: {$title}", $request->ip());

        return redirect()->route('portal.news.index')->with('success', 'Berita berhasil dihapus.');
    }
}
