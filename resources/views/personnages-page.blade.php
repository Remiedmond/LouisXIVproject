<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Décrets - LouisXIV</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    @livewireStyles
</head>
<body class="has-background-light" style="min-height: 100vh;">
    <x-navbar /> <section class="section">
        @livewire('personnages')
    </section>
    @livewire('cookie-consent')
    @livewireScripts
</body>
</html>
