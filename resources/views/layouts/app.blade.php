<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
        @unless (request()->boolean('modal'))
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        @auth
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('murids.index') }}">Murid</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('rayons.index') }}">Rayon</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('rombels.index') }}">Rombel</a>
                            </li>
                        @endauth
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            {{ __('Logout') }}
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>
        @endunless

        <main class="py-4">
            <div class="container">
                @yield('content')
            </div>
        </main>
    </div>

    @unless (request()->boolean('modal'))
        <div class="modal fade" id="resourceModal" tabindex="-1" aria-labelledby="resourceModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="resourceModalTitle">Detail</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <iframe id="resourceModalFrame" title="Form dan detail data" class="w-100 border-0" style="height: 70vh"></iframe>
                    </div>
                </div>
            </div>
        </div>
        <script>
            const resourceModal = document.getElementById('resourceModal');
            const resourceModalFrame = document.getElementById('resourceModalFrame');

            resourceModal.addEventListener('show.bs.modal', function (event) {
                const trigger = event.relatedTarget;
                if (!trigger || !trigger.matches('[data-modal-link]')) {
                    return;
                }

                const url = new URL(trigger.href, window.location.href);
                url.searchParams.set('modal', '1');
                resourceModalFrame.src = url.toString();
                document.getElementById('resourceModalTitle').textContent =
                    trigger.dataset.modalTitle || trigger.textContent.trim();
            });

            resourceModal.addEventListener('hidden.bs.modal', function () {
                resourceModalFrame.src = 'about:blank';
            });

            window.addEventListener('message', function (event) {
                if (event.origin !== window.location.origin ||
                    !event.data ||
                    event.data.type !== 'resource-saved') {
                    return;
                }

                window.location.reload();
            });
        </script>
    @endunless

    @if (request()->boolean('modal') && session()->has('success'))
        <script>
            window.parent.postMessage({ type: 'resource-saved' }, window.location.origin);
        </script>
    @endif
</body>
</html>
