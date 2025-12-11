<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Détails du Personnage - LouisXIV</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    @livewireStyles
</head>
<body class="has-background-white-ter" style="min-height: 100vh;">
    <x-navbar />

    @livewire('infos-personnage', ['id' => $id])
<x-footer />
    @livewireScripts
</body>
</html>
