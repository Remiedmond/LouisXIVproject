<!DOCTYPE html>
<html>
<head>
    <title>Connexion - LouisXIV</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
</head>
<body>
<section class="section">
    <div class="container" style="max-width: 400px;">
        <h1 class="title has-text-centered">Connexion</h1>

        <form action="{{ route('login.post') }}" method="POST" class="box">
            @csrf

            @if($errors->any())
                <div class="notification is-danger is-light">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="field">
                <label class="label">Email</label>
                <div class="control">
                    <input class="input" type="email" name="email" value="{{ old('email') }}" required>
                </div>
            </div>

            <div class="field">
                <label class="label">Mot de passe</label>
                <div class="control">
                    <input class="input" type="password" name="password" required>
                </div>
            </div>

            <button class="button is-primary is-fullwidth">Entrer</button>
        </form>

        <div class="has-text-centered mt-4">
            <a href="{{ route('register') }}">Pas encore de compte ? S'inscrire</a>
        </div>
    </div>
</section>
</body>
</html>
