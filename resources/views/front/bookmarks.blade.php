
@extends('layouts.front')

@section('title', 'Bookmark Saya')

@section('content')

    {{-- Header halaman --}}
    <div class="mb-8">
        <p class="text-sm font-bold uppercase tracking-wider text-primary">
            Koleksi Berita
        </p>

        <h1 class="mt-2 text-3xl font-extrabold">
            Bookmark Saya
        </h1>

        <p class="mt-2 text-base-content/70">
            Berita yang kamu simpan untuk dibaca kembali.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success mb-6">
            <x-icon name="check-circle" class="size-5" />
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Jumlah berita --}}
    <div class="mb-6 flex items-center justify-between">
        <h2 class="font-semibold">Berita Tersimpan</h2>

        <span class="badge badge-primary badge-outline">
            {{ $posts->count() }} berita
        </span>
    </div>

    {{-- Daftar bookmark --}}
    @if ($posts->isNotEmpty())

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

            @foreach ($posts as $post)

                <article class="card overflow-hidden border border-base-300 bg-base-100 shadow-sm">

                    {{-- Gambar --}}
                    @if ($post->image)
                        <figure class="aspect-video">
                            <img
                                src="{{ $post->image_url }}"
                                alt="{{ $post->title }}"
                                class="h-full w-full object-cover"
                            >
                        </figure>
                    @endif

                    <div class="card-body">

                        {{-- Kategori --}}
                        @if ($post->category)
                            <span class="badge badge-primary badge-outline w-fit">
                                {{ $post->category->name }}
                            </span>
                        @endif

                        {{-- Judul --}}
                        <h2 class="card-title text-lg">
                            <a
                                href="{{ route('news.show', $post) }}"
                                class="hover:text-primary"
                            >
                                {{ $post->title }}
                            </a>
                        </h2>

                        {{-- Ringkasan --}}
                        <p class="text-sm leading-relaxed text-base-content/70">
                            {{ \Illuminate\Support\Str::limit($post->excerpt, 120) }}
                        </p>

                        {{-- Tombol --}}
                        <div class="card-actions mt-4 justify-between">

                            <a
                                href="{{ route('news.show', $post) }}"
                                class="btn btn-primary btn-sm"
                            >
                                Baca Berita
                            </a>

                            <form
                                action="{{ route('bookmarks.toggle', $post) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus berita ini dari bookmark?')"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="btn btn-ghost btn-sm text-error"
                                >
                                    <x-icon name="trash-2" class="size-4" />
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </div>
                </article>

            @endforeach

        </div>

    @else

        {{-- Jika bookmark masih kosong --}}
        <div class="rounded-2xl border border-dashed border-base-300 bg-base-100 px-6 py-16 text-center">

            <div class="mb-5 flex justify-center">
                <div class="rounded-full bg-base-200 p-5">
                    <x-icon name="bookmark" class="size-10 text-base-content/50" />
                </div>
            </div>

            <h2 class="text-xl font-bold">
                Belum Ada Bookmark
            </h2>

            <p class="mx-auto mt-2 max-w-md text-sm text-base-content/70">
                Kamu belum menyimpan berita apa pun.
                Jelajahi berita dan simpan artikel yang ingin dibaca kembali.
            </p>

            <a href="{{ route('home') }}" class="btn btn-primary mt-6">
                <x-icon name="newspaper" class="size-4" />
                Jelajahi Berita
            </a>

        </div>

    @endif

@endsection