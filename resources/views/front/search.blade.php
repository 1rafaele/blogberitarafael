@extends('layouts.front')

@section('title', 'Hasil Pencarian: ' . $keyword)

@section('content')

    {{-- Header pencarian --}}
    <section class="mb-8">
        <div class="flex items-center gap-2 text-sm text-base-content/60">
            <x-icon name="search" class="size-4" />
            Hasil Pencarian
        </div>

        <h1 class="mt-2 text-3xl font-extrabold">
            Pencarian Berita
        </h1>

        <p class="mt-2 text-base-content/60">
            Kata kunci:
            <span class="font-bold text-primary">{{ $keyword }}</span>
        </p>

        <p class="mt-1 text-sm text-base-content/60">
            Ditemukan {{ $posts->total() }} berita.
        </p>
    </section>

    {{-- Daftar hasil pencarian --}}
    <section>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

            @forelse ($posts as $post)
                <x-news-card :post="$post" />
            @empty
                <div class="card col-span-full items-center p-12 text-center">
                    <x-icon name="search-x"
                            class="size-12 text-base-content/30" />

                    <h2 class="mt-3 text-xl font-bold">
                        Berita Tidak Ditemukan
                    </h2>

                    <p class="mt-2 text-sm text-base-content/60">
                        Maaf, tidak ada berita yang cocok dengan kata kunci
                        "{{ $keyword }}".
                    </p>

                    <a href="{{ route('home') }}"
                       class="btn btn-primary mt-5">
                        Kembali ke Beranda
                    </a>
                </div>
            @endforelse

        </div>

        {{-- Pagination --}}
        @if ($posts->hasPages())
            <div class="mt-8">
                {{ $posts->links() }}
            </div>
        @endif
    </section>

@endsection