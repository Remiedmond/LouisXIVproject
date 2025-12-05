<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Mon Profil - LouisXIV</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    @livewireStyles
</head>
<body class="has-background-light" style="min-height: 100vh;">

     <x-navbar />

    <div class="container">
        @livewire('profile')
    </div>

    @livewire('cookie-consent')
    @livewireScripts
</body>
</html>
