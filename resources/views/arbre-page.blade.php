<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Décrets - LouisXIV</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    @livewireStyles
</head>
<body class="has-background-light" style="min-height: 100vh;">
<x-navbar />
<div class="container mt-5">
    <h1 class="title has-text-centered">Arbre Généalogique</h1>
    @livewire('arbre-genealogique', ['personnageId' => $id])
</div>
    @livewireScripts
</body>
</html>
