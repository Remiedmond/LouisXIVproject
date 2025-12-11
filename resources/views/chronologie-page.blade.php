<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Chronologie du Règne</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="/css/app.css">
    @livewireStyles
</head>
<body class="royal-bg">
    <x-navbar />

    <section class="hero is-warning is-small mb-5">
        <div class="hero-body has-text-centered">
            <p class="title"> Chronologie Royale</p>
        </div>
    </section>

    <section class="section">
        @livewire('timeline-table')
    </section>

    <x-footer />
    @livewireScripts
</body>
</html>
