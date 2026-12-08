<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    /**
     * Menampilkan daftar berita yang disimpan pengunjung.
     */
    public function index()
    {
        $bookmarkIds = session()->get('bookmarks', []);

        $posts = Post::published()
            ->with('category')
            ->whereIn('id', $bookmarkIds)
            ->latest('published_at')
            ->get();

        return view('front.bookmarks', compact('posts'));
    }

    /**
     * Menambahkan atau menghapus bookmark.
     */
    public function toggle(Request $request, Post $post)
    {
        abort_unless($post->is_published, 404);

        $bookmarkIds = session()->get('bookmarks', []);

        if (in_array($post->id, $bookmarkIds)) {
            // Jika sudah tersimpan, hapus bookmark.
            $bookmarkIds = array_values(
                array_diff($bookmarkIds, [$post->id])
            );

            $message = 'Berita berhasil dihapus dari bookmark.';
        } else {
            // Jika belum tersimpan, tambahkan bookmark.
            $bookmarkIds[] = $post->id;

            $message = 'Berita berhasil ditambahkan ke bookmark.';
        }

        session()->put('bookmarks', $bookmarkIds);

        return back()->with('success', $message);
    }
}