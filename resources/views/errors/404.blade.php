<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>404 - Perdu dans les Jardins ?</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <style>
        body {
            background-color: #1a237e;
            background-image: url("https://www.transparenttextures.com/patterns/black-scales.png");
            min-height: 110vh;
            color: #fff;
            font-family: 'Garamond', 'Georgia', serif;

        }
        .error-content {
            border: 2px solid #daa520; /* Or */
            padding: 3rem;
            background-color: rgba(0, 0, 0, 0.6);
            background-image: url("https://www.transparenttextures.com/patterns/black-scales.png");
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(218, 165, 32, 0.3);
        }
        .royal-title {
            color: #daa520;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <section class="hero is-fullheight">
        <div class="hero-body">
            <div class="container has-text-centered">

                <div class="columns is-centered">
                    <div class="column is-8">
                        <div class="error-content">
                            <p class="is-size-1 has-text-warning mb-4">⚜️ 404 ⚜️</p>

                            <h1 class="title is-2 royal-title mb-5">
                                Vous êtes perdu, Monseigneur ?
                            </h1>

                            <p class="is-size-4 mb-6">
                                Il semble que cette salle du Château n'existe pas, ou qu'elle ait été rasée par ordre de l'architecte Mansart.
                            </p>

                            <p class="is-size-5 has-text-grey-light mb-6 is-italic">
                                "On ne s'égare pas à Versailles, on y flâne."
                            </p>

                            <a href="{{ url('/') }}" class="button is-warning is-outlined is-medium is-rounded">
                                <span>Retourner à la Cour</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</body>
</html>
