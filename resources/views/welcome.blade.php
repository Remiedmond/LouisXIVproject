<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Louis XIV - Immersion</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @livewireStyles

    <style>
        .royal-bg {
            background: linear-gradient(rgba(10, 10, 40, 0.85), rgba(10, 10, 40, 0.95)),
                        url('https://www.transparenttextures.com/patterns/black-scales.png');
            background-color: #0d1b2a;
            min-height: 100vh;
            background-attachment: fixed; /* Le fond reste fixe quand on scroll */
        }
        .royal-card {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 8px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(218, 165, 32, 0.2);
            height: 100%;
        }
        .royal-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 25px -5px rgba(218, 165, 32, 0.3), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: #daa520;
            z-index: 10;
        }
        .hero-title {
            font-family: 'Georgia', serif;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
            color: #f1c40f; /* Or */
        }
    </style>
</head>
<body class="royal-bg">

    <x-navbar />

    <section class="hero is-medium">
        <div class="hero-body has-text-centered">
            <p class="title is-1 hero-title">
                ⚜️ La Cour du Roi Soleil ⚜️
            </p>
            <p class="subtitle has-text-light is-3" style="font-family: 'Garamond', serif; font-style: italic;">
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

    <footer class="footer has-background-transparent has-text-white "style="background: #da3c20;">
        <div class="content has-text-centered">
            <p class="text-blue" >
                <strong class="has-text-warning ">LouisXIVproject</strong> .
            </p>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
