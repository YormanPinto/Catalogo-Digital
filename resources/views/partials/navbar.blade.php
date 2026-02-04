<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <span class="text-brand">Store</span>Page
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto gap-3 my-3 my-lg-0">
                <li class="nav-item"><a class="nav-link" href="#">Catálogos</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Contacto</a></li>
            </ul>
            
            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-outline-white btn-sm px-4">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="nav-link d-inline-block text-center text-nowrap mb-2 mb-lg-0">Iniciar Sesión</a>
                        <a href="{{ route('register') }}" class="btn btn-gold-pill btn-sm w-100 w-lg-auto">Comenzar Ahora</a>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</nav>
