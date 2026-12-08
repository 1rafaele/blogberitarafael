<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\PostView;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin beserta ringkasan data.
     */
    public function index()
    {
        // Statistik utama
        $stats = [
            'posts' => Post::count(),
            'published' => Post::published()->count(),
            'featured' => Post::where('is_featured', true)->count(),
            'categories' => Category::count(),
            'drafts' => Post::where('is_published', false)->count(),
            'views' => PostView::count(),
        ];

        // Berita terbaru
        $latestPosts = Post::with('category')
            ->latest()
            ->take(5)
            ->get();

        // Kunjungan selama 7 hari terakhir
        $startDate = now()->subDays(6)->toDateString();
        $endDate = now()->toDateString();

        $viewsByDate = PostView::query()
            ->whereBetween('viewed_on', [$startDate, $endDate])
            ->selectRaw('viewed_on, COUNT(*) as total')
            ->groupBy('viewed_on')
            ->orderBy('viewed_on')
            ->pluck('total', 'viewed_on');

        // Siapkan data grafik, termasuk hari tanpa kunjungan
        $dailyViews = collect(range(6, 0))->map(function ($daysAgo) use ($viewsByDate) {
            $date = now()->subDays($daysAgo)->toDateString();

            return [
                'label' => now()->subDays($daysAgo)->translatedFormat('d M'),
                'total' => (int) ($viewsByDate[$date] ?? 0),
            ];
        });

        // Lima berita dengan kunjungan terbanyak
        $popularPosts = Post::with('category')
            ->withCount('views')
            ->having('views_count', '>', 0)
            ->orderByDesc('views_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'latestPosts',
            'dailyViews',
            'popularPosts'
        ));
    }
}