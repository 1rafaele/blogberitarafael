<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\PostView;
use Illuminate\Http\Request;
class NewsController extends Controller
{
    /**
     * Halaman depan: slider, berita terkini, dan daftar berita terbaru.
     */
    public function home()
    {
        // Berita untuk slider: terbit + ditandai "tampil di slider", maksimal 5
        $sliderPosts = Post::published()
            ->where('is_featured', true)
            ->with('category')
            ->latest('published_at')
            ->take(5)
            ->get();

        // 4 berita paling baru untuk kolom "Terkini" di samping slider
        $trendingPosts = Post::published()->with('category')->latest('published_at')->take(4)->get();

        // Daftar berita terbaru dengan halaman (pagination) 6 berita per halaman
        $latestPosts = Post::published()->with(['category', 'user'])->latest('published_at')->paginate(6);

        // Kategori beserta jumlah berita yang sudah terbit
        $categories = Category::withCount(['posts' => fn ($query) => $query->published()])
            ->orderByDesc('posts_count')
            ->get();

        return view('front.home', compact('sliderPosts', 'trendingPosts', 'latestPosts', 'categories'));
    }

/**
 * Pencarian berita berdasarkan judul, ringkasan,
 * isi berita, dan kategori.
 */
public function search(Request $request)
{
    $validated = $request->validate([
        'q' => ['required', 'string', 'min:2', 'max:100'],
    ]);

    $keyword = trim($validated['q']);

    $posts = Post::published()
        ->with(['category', 'user'])
        ->where(function ($query) use ($keyword) {

            // Pencarian berdasarkan informasi berita
            $query->where('title', 'like', "%{$keyword}%")
                ->orWhere('excerpt', 'like', "%{$keyword}%")
                ->orWhere('body', 'like', "%{$keyword}%")

                // Pencarian berdasarkan nama kategori
                ->orWhereHas('category', function ($categoryQuery) use ($keyword) {
                    $categoryQuery->where('name', 'like', "%{$keyword}%")
                        ->orWhere('slug', 'like', "%{$keyword}%");
                });

        })
        ->latest('published_at')
        ->paginate(9)
        ->withQueryString();

    return view('front.search', compact('posts', 'keyword'));
}
    /**
     * Halaman detail berita.
     */
    public function show(Post $post)
{
    // Berita draft tidak boleh dibuka pengunjung
    abort_unless($post->is_published, 404);

    // Catat kunjungan maksimal satu kali per sesi per berita per hari
    PostView::firstOrCreate([
        'post_id' => $post->id,
        'session_id' => session()->getId(),
        'viewed_on' => now()->toDateString(),
    ]);

    $post->load(['category', 'user']);

    // Berita lain dari kategori yang sama
    $relatedPosts = Post::published()
        ->where('category_id', $post->category_id)
        ->where('id', '!=', $post->id)
        ->latest('published_at')
        ->take(3)
        ->get();

    $latestPosts = Post::published()
        ->where('id', '!=', $post->id)
        ->latest('published_at')
        ->take(5)
        ->get();

    return view('front.show', compact('post', 'relatedPosts', 'latestPosts'));
}

    /**
     * Halaman daftar berita per kategori.
     */
    public function category(Category $category)
    {
        $posts = $category->posts()
            ->published()
            ->with(['category', 'user'])
            ->latest('published_at')
            ->paginate(9);

        return view('front.category', compact('category', 'posts'));
    }
}