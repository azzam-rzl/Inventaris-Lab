<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Inventaris Lab</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/inventaris.css') }}">
</head>
<body>
    <a class="visually-hidden-focusable app-skip-link" href="#konten">Langsung ke konten</a>

    @auth
        <div class="app-shell">
            <aside class="app-sidebar">
                <a class="app-brand" href="{{ route('barang.index') }}">
                    <span class="app-brand-mark" aria-hidden="true">IL</span>
                    <span>Inventaris Lab<span class="app-brand-caption">Laboratorium Komputer</span></span>
                </a>

                <nav class="app-nav" aria-label="Menu inventaris">
                    @foreach (['barang' => 'Barang', 'kategori' => 'Kategori', 'ruangan' => 'Ruangan', 'penanggung-jawab' => 'Penanggung Jawab'] as $menu => $label)
                        <a class="app-nav-link {{ request()->routeIs($menu.'.*') ? 'is-current' : '' }}"
                            href="{{ route($menu.'.index') }}"
                            @if (request()->routeIs($menu.'.*')) aria-current="page" @endif>
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>

                <div class="app-account">
                    <span class="app-account-name">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light">Keluar</button>
                    </form>
                </div>
            </aside>

            <main id="konten" class="app-main">
                @if (session('success'))
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    @else
        <main id="konten" class="app-auth">
            @yield('content')
        </main>
    @endauth
</body>
</html>
