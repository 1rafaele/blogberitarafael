@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    {{-- Sapaan admin --}}
    <div class="card bg-gradient-to-r from-secondary to-primary text-white shadow-lg">
        <div class="card-body flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <p class="text-sm text-white/80">Selamat datang kembali,</p>
                <h2 class="mt-1 text-3xl font-extrabold">
                    {{ auth()->user()->name }} 
                </h2>
                <p class="mt-2 text-white/90">
                    {{ now()->translatedFormat('l, d F Y') }}
                </p>
            </div>

            <a href="{{ route('admin.posts.create') }}"
               class="btn self-start border-0 bg-white text-secondary hover:bg-white/90 md:self-auto">
                <x-icon name="plus" class="size-5" />
                Tulis Berita
            </a>
        </div>
    </div>

    {{-- Kartu statistik --}}
    @php
        $cards = [
            ['Total Berita', $stats['posts'], 'newspaper', 'bg-secondary/10 text-secondary'],
            ['Sudah Terbit', $stats['published'], 'check-circle', 'bg-success/15 text-success'],
            ['Tampil di Slider', $stats['featured'], 'star', 'bg-accent/20 text-amber-600'],
            ['Kategori', $stats['categories'], 'tag', 'bg-primary/10 text-primary'],
            ['Total Kunjungan', $stats['views'], 'eye', 'bg-info/15 text-info'],
            ['Berita Draft', $stats['drafts'], 'file-edit', 'bg-warning/15 text-warning'],
        ];
    @endphp

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($cards as [$label, $value, $icon, $color])
            <div class="card">
                <div class="card-body flex-row items-center gap-4">
                    <div class="flex size-12 items-center justify-center rounded-xl {{ $color }}">
                        <x-icon :name="$icon" class="size-6" />
                    </div>

                    <div>
                        <p class="text-sm text-base-content/60">{{ $label }}</p>
                        <p class="text-2xl font-extrabold">{{ number_format($value) }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Grafik kunjungan 7 hari terakhir --}}
    @php
        $maxDailyViews = max(1, $dailyViews->max('total'));
    @endphp

    <div class="card mt-6">
        <div class="card-header">
            <h3 class="card-title">Kunjungan 7 Hari Terakhir</h3>
            <p class="text-sm text-base-content/60">
                Jumlah kunjungan artikel per hari
            </p>
        </div>

        <div class="card-body">
            <div class="flex h-56 items-end gap-3 border-b border-base-content/10 px-2">
                @foreach ($dailyViews as $day)
                    @php
                        $barHeight = $day['total'] > 0
                            ? max(5, ($day['total'] / $maxDailyViews) * 100)
                            : 2;
                    @endphp

                    <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-xs font-semibold">
                            {{ $day['total'] }}
                        </span>

                        <div class="w-full rounded-t-lg bg-primary transition-all"
                             style="height: {{ $barHeight }}%">
                        </div>

                        <span class="whitespace-nowrap text-xs text-base-content/60">
                            {{ $day['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Berita paling banyak dibaca --}}
    <div class="card mt-6">
        <div class="card-header">
            <h3 class="card-title">Berita Paling Banyak Dibaca</h3>
        </div>

        <ul class="divide-y divide-base-content/10">
            @forelse ($popularPosts as $post)
                <li class="flex items-center justify-between gap-4 px-6 py-4">
                    <div class="min-w-0">
                        <p class="truncate font-semibold">
                            {{ $post->title }}
                        </p>

                        <p class="text-xs text-base-content/60">
                            {{ $post->category?->name ?? 'Tanpa kategori' }}
                        </p>
                    </div>

                    <div class="shrink-0 text-right">
                        <p class="font-bold text-primary">
                            {{ number_format($post->views_count) }}
                        </p>
                        <p class="text-xs text-base-content/60">kunjungan</p>
                    </div>
                </li>
            @empty
                <li class="px-6 py-10 text-center text-sm text-base-content/60">
                    Belum ada kunjungan berita.
                </li>
            @endforelse
        </ul>
    </div>

    {{-- Berita terbaru --}}
    <div class="card mt-6">
        <div class="card-header flex items-center justify-between">
            <h3 class="card-title">Berita Terbaru</h3>

            <a href="{{ route('admin.posts.index') }}"
               class="link link-secondary link-hover text-sm font-semibold">
                Lihat semua
            </a>
        </div>

        <ul class="divide-y divide-base-content/10">
            @forelse ($latestPosts as $post)
                <li class="flex items-center justify-between gap-4 px-6 py-4">
                    <div class="min-w-0">
                        <p class="truncate font-semibold">
                            {{ $post->title }}
                        </p>

                        <p class="text-xs text-base-content/60">
                            {{ $post->category?->name ?? 'Tanpa kategori' }}
                            ·
                            {{ $post->created_at->diffForHumans() }}
                        </p>
                    </div>

                    <a href="{{ route('admin.posts.edit', $post) }}"
                       class="btn btn-circle btn-text btn-sm text-warning"
                       title="Edit">
                        <x-icon name="pencil" class="size-5" />
                    </a>
                </li>
            @empty
                <li class="px-6 py-10 text-center text-sm text-base-content/60">
                    Belum ada berita.
                </li>
            @endforelse
        </ul>
    </div>
@endsection
