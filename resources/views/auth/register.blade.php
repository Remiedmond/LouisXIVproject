<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription - LouisXIVproject</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<section class="section">
    <div class="container">
        <div class="columns is-centered">
            <div class="column is-one-third-desktop is-half-tablet">

                <h1 class="title has-text-centered">Rejoindre la Cour</h1>
                <p class="subtitle has-text-centered is-6">Créez votre compte pour accéder au Royaume.</p>

                <form action="{{ route('register.post') }}" method="POST" class="box">
                    @csrf

                    <div class="field">
                        <label class="label">Nom complet</label>
                        <div class="control has-icons-left">
                            <input
                                class="input @error('name') is-danger @enderror"
                                type="text"
                                name="name"
                                placeholder="Jean-Baptiste Poquelin"
                                value="{{ old('name') }}"
                                required autofocus
                            >
                            <span class="icon is-small is-left">
                                <i class="fas fa-user"></i>
                            </span>
                        </div>
                        @error('name')
                            <p class="help is-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="label">Adresse Email</label>
                        <div class="control has-icons-left">
                            <input
                                class="input @error('email') is-danger @enderror"
                                type="email"
                                name="email"
                                placeholder="moliere@versailles.fr"
                                value="{{ old('email') }}"
                                required
                            >
                            <span class="icon is-small is-left">
                                <i class="fas fa-envelope"></i>
                            </span>
                        </div>
                        @error('email')
                            <p class="help is-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="label">Mot de passe</label>

                        <div class="control has-icons-left has-icons-right">
                            <input
                                id="passwordRegister"
                                class="input @error('password') is-danger @enderror"
                                type="password"
                                name="password"
                                placeholder="********"
                                required
                            >
                            <span class="icon is-small is-left">
                                <i class="fas fa-lock"></i>
                            </span>

                            <span class="icon is-small is-right" style="pointer-events: initial; cursor: pointer;" onclick="toggleRegisterPassword()">
                                <i class="fas fa-eye" id="toggleIconRegister"></i>
                            </span>
                        </div>

                        @error('password')
                            <p class="help is-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field mt-5">
                        <div class="control">
                            <button class="button is-primary is-fullwidth has-text-weight-bold">
                                S'inscrire
                            </button>
                        </div>
                    </div>

                </form>

                <p class="has-text-centered mt-4">
                    <a href="{{ route('login') }}" class="has-text-grey">
                        Déjà membre ? Se connecter
                    </a>
                </p>

            </div>
        </div>
    </div>
</section>

<script>
    function toggleRegisterPassword() {
        var input = document.getElementById("passwordRegister");
        var icon = document.getElementById("toggleIconRegister");

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }
</script>

</body>
</html>
