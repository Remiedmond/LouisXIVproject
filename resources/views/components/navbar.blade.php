<nav class="navbar" role="navigation" aria-label="main navigation">

  <style>
        @import url('https://fonts.cdnfonts.com/css/lt-perfume');
        .navbar{
            background: #da3c20;
            padding: 2rem;
            background-image: url("https://www.transparenttextures.com/patterns/black-scales.png");
        }
        .font-lt-perfume {
            font-family: 'LT Perfume', sans-serif;
            color: #fff;
        }
        .font-lt-perfume:hover{
            font-family: 'LT Perfume', sans-serif;
            color: #e0cccc;
        }
        .font-lt-perfume a{
            text-decoration: none;
        }
        .couronne{
            max-width: 70px;
        }
        @media screen and (max-width: 1023px) {
            .navbar-menu {
                background-color: #da3c20;
                box-shadow: 0 8px 16px rgba(10, 10, 10, .1);
                padding: .5rem 0;
            }
        }
            </style>

    <div class="container">
        <div style="gap: 4rem;">
            <a class="font-lt-perfume has-text-weight-bold is-size-2" href="/">
                Le Royaume des Courtisans
            </a>
            <img class="couronne" src="/img/Couronne.png" alt="Couronne">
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
                                <a href="{{ route('personnages') }}" class="button is-info is-light">Les personnages </a>
                            @endif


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


