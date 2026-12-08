<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Berita Terkini Hari Ini') - {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-base-200 font-sans antialiased">

    {{-- TOP BAR --}}
    <div class="bg-slate-900 text-xs text-slate-300">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-2">
            <span class="flex items-center gap-1.5">
                <x-icon name="calendar" class="size-4" />
                {{ now()->translatedFormat('l, d F Y') }}
            </span>

            <a href="{{ route('login') }}" class="flex items-center gap-1.5 hover:text-white">
                <x-icon name="user" class="size-4" />
                Admin
            </a>
        </div>
    </div>

    {{-- HEADER DAN NAVIGASI --}}
    <header x-data="{ menuOpen: false }" class="sticky top-0 z-30 bg-base-100 shadow-sm">

        <div class="navbar mx-auto max-w-7xl px-4 py-3">

            <div class="navbar-start">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-gradient-to-br from-primary to-orange-500 text-white shadow-lg shadow-primary/30">
                        <x-icon name="newspaper" class="size-6" />
                    </span>

                    <span class="text-2xl font-extrabold tracking-tight">
                        Portal<span class="text-primary">Berita</span>
                    </span>
                </a>
            </div>

            <div class="navbar-end gap-2">

                {{-- Pencarian desktop --}}
                <form action="{{ route('news.search') }}"
                      method="GET"
                      class="hidden items-center gap-2 sm:flex">

                    <div class="relative">
                        <x-icon name="search"
                                class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-base-content/50" />

                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari berita..."
                            minlength="2"
                            maxlength="100"
                            required
                            aria-label="Cari berita"
                            class="input input-bordered input-sm w-40 pl-9 md:w-52"
                        />
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm" aria-label="Cari">
                        <x-icon name="search" class="size-4" />
                    </button>
                </form>

                {{-- Bookmark --}}
                <a href="{{ route('bookmarks.index') }}"
                   class="btn btn-ghost btn-sm">
                    <x-icon name="bookmark" class="size-4" />
                    <span class="hidden sm:inline">Bookmark</span>
                    @php
                        $bookmarkCount = count(session('bookmarks', []));
                    @endphp

                    @if ($bookmarkCount > 0)
                        <span class="badge badge-primary badge-sm">
                            {{ $bookmarkCount }}
                        </span>
                    @endif
                </a>

                {{-- Login admin --}}
                <a href="{{ route('login') }}"
                   class="btn btn-primary btn-soft btn-sm hidden md:inline-flex">
                    <x-icon name="user" class="size-4" />
                    Masuk Admin
                </a>

                {{-- Menu HP --}}
                <button @click="menuOpen = !menuOpen"
                        class="btn btn-text btn-square md:hidden"
                        aria-label="Menu">
                    <x-icon name="menu" class="size-6" x-show="!menuOpen" />
                    <x-icon name="x-mark" class="size-6" x-show="menuOpen" x-cloak />
                </button>

            </div>
        </div>

        {{-- MENU KATEGORI --}}
        <nav class="bg-primary">
            <div :class="menuOpen ? 'block' : 'hidden'"
                 class="mx-auto max-w-7xl px-4 md:block">

                <ul class="flex flex-col py-2 text-sm font-semibold text-primary-content md:flex-row md:items-center md:gap-1 md:py-0">

                    {{-- Pencarian HP --}}
                    <li class="px-3 py-3 sm:hidden">
                        <form action="{{ route('news.search') }}" method="GET" class="flex gap-2">
                            <input
                                type="search"
                                name="q"
                                value="{{ request('q') }}"
                                placeholder="Cari berita..."
                                minlength="2"
                                maxlength="100"
                                required
                                class="input input-bordered input-sm min-w-0 flex-1 text-base-content"
                            />

                            <button type="submit" class="btn btn-sm btn-neutral" aria-label="Cari berita">
                                <x-icon name="search" class="size-4" />
                            </button>
                        </form>
                    </li>

                    {{-- Beranda --}}
                    <li>
                        <a href="{{ route('home') }}"
                           class="flex items-center gap-1.5 px-3 py-3 hover:bg-black/15 {{ request()->routeIs('home') ? 'bg-black/20' : '' }}">
                            <x-icon name="home" class="size-4" />
                            Beranda
                        </a>
                    </li>

                    {{-- Kategori --}}
                    @foreach ($navCategories as $navCategory)
                        <li>
                            <a href="{{ route('news.category', $navCategory) }}"
                               class="block px-3 py-3 hover:bg-black/15 {{ request()->is('kategori/' . $navCategory->slug) ? 'bg-black/20' : '' }}">
                                {{ $navCategory->name }}
                            </a>
                        </li>
                    @endforeach

                </ul>
            </div>
        </nav>
    </header>

    {{-- KONTEN UTAMA --}}
    <main class="mx-auto max-w-7xl px-4 py-8">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="mt-12 bg-slate-900 text-slate-400">

        <div class="footer mx-auto max-w-7xl px-4 py-12">

            <div>
                <p class="text-xl font-extrabold text-white">
                    Portal<span class="text-primary">Berita</span>
                </p>

                <p class="mt-3 max-w-xs text-sm leading-relaxed">
                    Aplikasi berita sederhana untuk praktikum Framework Programming menggunakan Laravel, Tailwind CSS, dan Alpine.js.
                </p>
            </div>

            <div>
                <p class="footer-title text-white opacity-100">Kategori</p>

                <ul class="grid grid-cols-2 gap-2 text-sm">
                    @foreach ($navCategories as $navCategory)
                        <li>
                            <a href="{{ route('news.category', $navCategory) }}"
                               class="link link-hover text-slate-400 hover:text-white">
                                {{ $navCategory->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <p class="footer-title text-white opacity-100">Redaksi</p>
                <p class="text-sm">
                    Program Studi Ilmu Komputer<br>
                    Mata Kuliah Framework Programming
                </p>
            </div>

        </div>

        <div class="border-t border-white/10 py-4 text-center text-xs">
            &copy; {{ date('Y') }} PortalBerita. Dibuat dengan Laravel.
        </div>

    </footer>

</body>
</html>
