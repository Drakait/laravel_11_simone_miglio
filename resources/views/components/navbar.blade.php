<nav class="navbar navbar-expand-lg glass-nav sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('homepage') }}">Blog</a>

        <button id="theme-toggle" type="button" class="btn glass-btn ms-auto me-2 px-3 py-1 order-lg-last ms-lg-0 me-lg-0 px-lg-4 py-lg-2">
            <span class="d-lg-none">Tema</span>
            <span class="d-none d-lg-inline">Cambia tema</span>
        </button>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('homepage') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('article.index') }}">Articoli</a>
                </li>
            
                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('article.create') }}">Crea articolo</a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="nav-link">Esci</button>
                        </form>
                    </li>
                @endauth
                
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Accedi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Registrati</a>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>