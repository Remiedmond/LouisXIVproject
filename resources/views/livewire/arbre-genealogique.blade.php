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
            width: 140px;
            cursor: pointer;
            transition: transform 0.2s;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            background: white;
            text-align: center;
        }
        .mini-card:hover {
            transform: scale(1.05);
            border-color: #3e8ed0;
        }
        .mini-card img {
            width: 100%;
            height: 100px;
            object-fit: cover;
        }
        .mini-card.is-active {
            border: 2px solid #48c774;
            box-shadow: 0 0 10px rgba(72, 199, 116, 0.3);
            transform: scale(1.1);
        }
        .name-tag {
            padding: 5px;
            font-size: 0.8rem;
            font-weight: bold;
        }
    </style>

    <div class="tree-container">

        <div class="generation">

            @if($p->pere)
                <div class="mini-card" wire:click="selectNewCenter({{ $p->pere->id }})">
                    @if($p->pere->image_path)
                        <img src="{{ asset('storage/'.$p->pere->image_path) }}" style="object-fit: cover; object-position: center 20%;">
                    @else
                        <div class="has-background-grey-lighter" style="height:100px"></div>
                    @endif
                    <div class="name-tag">{{ $p->pere->nom }}</div>
                    <div class="name-tag">{{ $p->pere->dates }}</div>
                    <span class="tag is-info is-light is-rounded" style="font-size: 0.6rem">Père</span>
                </div>
            @else
                <div class="mini-card has-background-light" style="opacity: 0.5; cursor: default;">
                    <div style="height:100px; display:flex; align-items:center; justify-content:center;">?</div>
                    <div class="name-tag">Inconnu</div>
                </div>
            @endif

            @if($p->mere)
                <div class="mini-card" wire:click="selectNewCenter({{ $p->mere->id }})">
                    @if($p->mere->image_path)
                        <img src="{{ asset('storage/'.$p->mere->image_path) }}"style="object-fit: cover; object-position: center 20%;">
                    @else
                        <div class="has-background-grey-lighter" style="height:100px"></div>
                    @endif
                    <div class="name-tag">{{ $p->mere->nom }}</div>
                    <div class="name-tag">{{ $p->mere->dates }}</div>
                    <span class="tag is-danger is-light is-rounded" style="font-size: 0.6rem">Mère</span>
                </div>
            @else
                <div class="mini-card has-background-light" style="opacity: 0.5; cursor: default;">
                    <div style="height:100px; display:flex; align-items:center; justify-content:center;">?</div>
                    <div class="name-tag">Inconnue</div>
                </div>
            @endif

        </div>

        <div class="connector"></div>

        <div class="generation">
            <div class="mini-card is-active">
                @if($p->image_path)
                    <img src="{{ asset('storage/'.$p->image_path) }}" style="object-fit: cover; object-position: center 20%;">
                @else
                    <div class="has-background-grey-lighter" style="height:100px"></div>
                @endif
                <div class="name-tag">{{ $p->nom }}</div>
                <div class="name-tag">{{ $p->dates }}</div>
                <div class="is-size-7 has-text-grey pb-1">{{ $p->role }}</div>
            </div>
        </div>

        @if($p->tous_les_enfants->count() > 0)
            <div class="connector"></div>
        @endif

        <div class="generation">
            @forelse($p->tous_les_enfants as $enfant)
                <div class="mini-card" wire:click="selectNewCenter({{ $enfant->id }})">
                    @if($enfant->image_path)
                        <img src="{{ asset('storage/'.$enfant->image_path) }}" style="object-fit: cover; object-position: center 20%;">
                    @else
                        <div class="has-background-grey-lighter" style="height:100px"></div>
                    @endif
                    <div class="name-tag">{{ $enfant->nom }}</div>
                    <div >{{ $enfant->dates }}</div>
                </div>
            @empty
                <div class="notification is-light is-size-7 p-2">
                    Pas de descendance connue
                </div>
            @endforelse
        </div>

    </div>
</div>
