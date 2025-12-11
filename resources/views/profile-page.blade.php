<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Mon Profil - LouisXIV</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
     <link rel="stylesheet" href="/css/app.css">
    @livewireStyles
</head>
<body class="royal-bg">
     <x-navbar />

    <div class="container">
        @livewire('profile')
    </div>

    @livewire('cookie-consent')
    <x-footer />
    @livewireScripts
</body>
</html>
