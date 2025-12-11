<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Louis XIV - Immersion</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="/css/navetfooter.css">


    @livewireStyles

    <style>


    </style>
</head>
<body class="royal-bg">

    <x-navbar />

    <section class="hero is-medium">
        <div class="hero-body has-text-centered">
            <p class="title is-1 hero-title">
                ⚜️ La Cour du Roi Soleil ⚜️
            </p>
            <p class="subtitle has-text-light is-3" style="font-family: 'LT Perfume', sans-serif; font-style: italic;">
                "L'État, c'est moi."
            </p>
            <div class="is-flex is-justify-content-center mt-4">
                <span style="width: 100px; height: 2px; background: #daa520;"></span>
            </div>
        </div>
    </section>

    <section class="section">

        @livewire('home-personnages')

    </section>

    <x-footer />

    @livewireScripts
</body>
</html>
