<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>403 - Halte là !</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <style>
        body {
            background-color: #771820;
            color: #fff;
            height: 130vh;
            font-family: 'Garamond', 'Georgia', serif;
            background-image: url("https://www.transparenttextures.com/patterns/black-scales.png");
        }
        .error-content {
            border: 4px double #daa520;
            padding: 3rem;
            background-color: rgba(0, 0, 0, 0.6);
            border-radius: 4px;
        }
        .crossed-swords {
            font-size: 5rem;
            color: #e74c3c;
            margin-bottom: 1rem;
            text-shadow: 0 0 10px rgba(231, 76, 60, 0.5);
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <section class="hero is-fullheight">
        <div class="hero-body">
            <div class="container has-text-centered">

                <div class="columns is-centered">
                    <div class="column is-6">
                        <div class="error-content">
                            <p class="is-size-1 has-text-warning mb-4">⚜️ 403 ⚜️</p>

                            <div class="crossed-swords">
                                <i class="fas fa-times-circle"></i>
                            </div>

                            <h1 class="title is-2 has-text-white mb-2">
                                HOLÀ !
                            </h1>
                            <h2 class="subtitle is-4 has-text-warning">
                                Accès Interdit (403)
                            </h2>

                            <hr style="background-color: #daa520; height: 1px; opacity: 0.5;">

                            <p class="is-size-5 mb-5">
                                Vos titres de noblesse ne suffisent pas pour entrer ici. <br>
                                Ces appartements sont réservés au Roi Soleil.
                            </p>

                            <p class="has-text-grey-light is-size-6 mb-6">
                                <em>N'insistez pas, ou j'appelle les Mousquetaires.</em>
                            </p>

                            <a href="{{ url('/') }}" class="button is-white is-outlined is-medium">
                                Reculer prudemment
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</body>
</html>
