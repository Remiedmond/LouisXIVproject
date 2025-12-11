<div class="p-5">

    <style>
        .tree-container {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .generation {
            display: flex;
            justify-content: center;
            gap: 2rem;
            position: relative;
        }
        .connector {
            width: 2px;
            height: 30px;
            background-color: #ccc;
            margin: 0 auto;
        }

        .mini-card {
            position: relative;
            width: 210px;
            min-height: 310px;
            cursor: pointer;
            transition: transform 0.2s;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            background: white;
            text-align: center;
        }

        .mini-card::after {
            content: "Cliquez sur moi pour voir mon arbre généalogique.";
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            transform: translate(-50%, -50%);
            background: transparent;
            color: #fff;
            font-size: 14px;
            font-weight: bold;
            opacity: 0;
            text-shadow: 0 0 7px black;
            padding: 0 10px;
            transition: opacity 0.3s ease;
            pointer-events: none;
            z-index: 2;
            text-align: center;
        }

        .mini-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1;
        }

        .mini-card:hover {
            transform: scale(1.05);
            border-color: #b8860b;
            box-shadow: 0 0 10px rgba(72, 199, 116, 0.3);
        }

        .mini-card:hover::after {
            opacity: 1;
        }

        .mini-card:hover::before {
            opacity: 1;
        }

        .mini-card img,
        .mini-card2 img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .mini-card2 {
            width: 210px;
            min-height: 210px;
            cursor: pointer;
            transition: transform 0.2s;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            background: white;
            text-align: center;
        }
        .mini-card2.is-active {
            border: 2px solid #48c774;
            box-shadow: 0 0 10px rgba(72, 199, 116, 0.3);
            transform: scale(1.1);
        }
        .name-tag {
            padding: 5px;
            font-size: 1rem;
            font-weight: bold;
            color:#daa520;
        }
        .date-tag {
            padding: 5px;
            font-size: 0.8rem;
            font-weight: bold;
            color:#201909;
        }
    </style>

    <div class="tree-container">

        <div class="generation">

            @if($p->pere)
                <div  class="mini-card" wire:click="selectNewCenter({{ $p->pere->id }})">
                    @if($p->pere->image_path)
                        <img src="{{ asset('storage/'.$p->pere->image_path) }}" style="object-fit: cover; object-position: center 20%;">
                    @else
                        <div class="has-background-grey-lighter" style="height:100px"></div>
                    @endif
                    <div class="name-tag">{{ $p->pere->nom }}</div>
                    <div class="date-tag">{{ $p->pere->dates }}</div>
                    <span class="tag is-info is-light is-rounded" style="font-size: 0.6rem">Père</span>
                </div>
            @else
                <div class="mini-card has-background-light" style="opacity: 0.5; cursor: default;">
                    <div style="height:100px; display:flex; align-items:center; justify-content:center;">?</div>
                    <div class="name-tag">Inconnu </br> ?</div>
                </div>
            @endif

            @if($p->mere)
                <div style="color:#daa520" class="mini-card" wire:click="selectNewCenter({{ $p->mere->id }})">
                    @if($p->mere->image_path)
                        <img src="{{ asset('storage/'.$p->mere->image_path) }}"style="object-fit: cover; object-position: center 20%;">
                    @else
                        <div class="has-background-grey-lighter" style="height:100px"></div>
                    @endif
                    <div class="name-tag">{{ $p->mere->nom }}</div>
                    <div class="date-tag">{{ $p->mere->dates }}</div>
                    <span class="tag is-danger is-light is-rounded" style="font-size: 0.6rem">Mère</span>
                </div>
            @else
                <div class="mini-card has-background-light" style="opacity: 0.5; cursor: default;">
                    <div style="height:100px; display:flex; align-items:center; justify-content:center;">?</div>
                    <div class="name-tag">Inconnue </br> ?</div>
                </div>
            @endif

        </div>

        <div class="connector"></div>

        <div style="color:#daa520" class="generation">
            <div class="mini-card2 is-active">
                @if($p->image_path)
                    <img src="{{ asset('storage/'.$p->image_path) }}" style="object-fit: cover; object-position: center 20%;">
                @else
                    <div class="has-background-grey-lighter" style="height:100px"></div>
                @endif
                <div class="name-tag">{{ $p->nom }}</div>
                <div class="date-tag">{{ $p->dates }}</div>
                <div class="is-size-7 has-text-grey pb-1">{{ $p->role }}</div>
            </div>
        </div>

        @if($p->tous_les_enfants->count() > 0)
            <div class="connector"></div>
        @endif

        <div style="color:#daa520" class="generation">
            @forelse($p->tous_les_enfants as $enfant)
                <div class="mini-card" wire:click="selectNewCenter({{ $enfant->id }})">
                    @if($enfant->image_path)
                        <img src="{{ asset('storage/'.$enfant->image_path) }}" style="object-fit: cover; object-position: center 20%;">
                    @else
                        <div class="has-background-grey-lighter" style="height:100px"></div>
                    @endif
                    <div class="name-tag">{{ $enfant->nom }}</div>
                    <div class="date-tag">{{ $enfant->dates }}</div>
                </div>
            @empty
                <div class="notification is-light is-size-7 mt-5 p-8">
                    Pas de descendance connue
                </div>
            @endforelse
        </div>

    </div>
</div>
