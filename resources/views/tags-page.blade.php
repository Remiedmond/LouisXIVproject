<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Gestion des Tags - LouisXIV</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
     <link rel="stylesheet" href="/css/app.css">
    @livewireStyles
</head>
<body class="royal-bg">

    <x-navbar />

    <section class="section">
        <div class="container">
            <h1 class="title">Dictionnaire des Étiquettes</h1>
            <p style="color: white" class="subtitle">Gérez ici les catégories (Rangs, Familles, Titres...)</p>

            <div class="columns is-centered">
                <div class="column is-8">
                    @livewire('tag-table')
                </div>
            </div>
        </div>
    </section>
    <x-footer />

    @livewireScripts
</body>
</html>
