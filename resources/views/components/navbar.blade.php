<nav class="navbar is-white has-shadow" role="navigation" aria-label="main navigation">
    <div class="container">
        <div class="navbar-brand">
            <a class="navbar-item has-text-weight-bold is-size-4" href="/">
                LouisXIV
            </a>
        </div>

        <div id="navbarBasicExample" class="navbar-menu is-active">
            <div class="navbar-end">
                <div class="navbar-item">
                    <div class="buttons">

                        @auth
                            @if(Auth::user()->role === 'admin')
                                <a href="/admin" class="button is-warning is-light">
                                    <strong>Admin</strong>
                                </a>
                                <a href="{{ route('tags') }}" class="button is-primary is-light">
                                     Étiquettes
                                </a>
                            @endif

                            <a href="{{ route('personnages') }}" class="button is-info is-light">Les personnages </a>
                            <a href="{{ route('decrees') }}" class="button is-info is-light">Les décrets du Roi </a>
                            <a href="{{ route('arbre') }}" class="button is-info is-light">Arbre </a>

                            <a href="{{ route('profile') }}" class="button is-info is-light">Mon Profil </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="button is-danger is-light"> Déconnexion </button>
                            </form>

                        @else
                            <a href="{{ route('register') }}" class="button is-primary">
                                <strong>S'inscrire</strong>
                            </a>
                            <a href="{{ route('login') }}" class="button is-light">Se connecter </a>
                        @endauth

                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
