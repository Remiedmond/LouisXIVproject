<div class="container is-max-desktop">

    <div class="level mb-6">
        <div class="level-left">
            <div class="field has-addons">
                <div class="control has-icons-left">
                    <input class="input is-rounded" type="text" wire:model.live.debounce.300ms="search" placeholder="Rechercher une date, un fait...">
                    <span class="icon is-small is-left"><i class="fas fa-search"></i></span>
                </div>
            </div>
        </div>
        <div class="level-right">
            <button class="button is-rounded is-warning is-light" wire:click="toggleSort">
                <span class="icon"><i class="fas fa-sort"></i></span>
                <span>{{ $sortDirection === 'asc' ? 'Chronologique' : 'Plus récents' }}</span>
            </button>
        </div>
    </div>

    <style>
        .timeline {
            position: relative;
            padding: 20px 0;
        }
        /* La ligne verticale centrale */
        .timeline::before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            left: 24px; /* Position de la ligne */
            width: 4px;
            background: #daa520; /* Or */
            border-radius: 2px;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 3rem;
            padding-left: 60px; /* Espace pour la ligne */
        }
        /* Le point sur la ligne */
        .timeline-dot {
            position: absolute;
            left: 16px;
            top: 0;
            width: 20px;
            height: 20px;
            background: #1a237e; /* Bleu roi */
            border: 4px solid #daa520; /* Or */
            border-radius: 50%;
            z-index: 1;
            transition: transform 0.3s;
        }
        .timeline-item:hover .timeline-dot {
            transform: scale(1.3);
        }
        .timeline-date {
            font-family: 'Garamond', serif;
            font-weight: bold;
            font-size: 1.2rem;
            color: #daa520;
            margin-bottom: 0.5rem;
        }
    </style>

    <div class="timeline">
        @foreach($evenements as $event)
            <div class="timeline-item" wire:key="evt-{{ $event->id }}">

                <div class="timeline-dot"></div>

                <div class="card royal-card"> <div class="card-content">
                        <div class="columns is-vcentered">

                            <div class="column is-narrow has-text-centered">
                                <div class="timeline-date">{{ $event->date_evenement->year }}</div>
                                <span class="tag is-light is-rounded">{{ $event->date_evenement->format('d M') }}</span>
                            </div>

                            <div class="column">
                                <p class="title is-5">{{ $event->titre }}</p>
                                <p class="subtitle is-6 has-text-grey">{{ Str::limit($event->description, 150) }}</p>
                            </div>

                            @if($event->image_path)
                                <div class="column is-narrow">
                                    <figure class="image is-96x96">
                                        <img src="{{ asset('storage/'.$event->image_path) }}" class="is-rounded" style="object-fit:cover">
                                    </figure>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        @endforeach
    </div>

    @if($evenements->count() < $total)
        <div x-intersect="$wire.loadMore()" class="has-text-centered p-5">
            <span class="icon is-large has-text-warning">
                <i class="fas fa-feather-alt fa-flip"></i> </span>
            <p class="is-size-7">Le scribe écrit la suite...</p>
        </div>
    @endif

</div>
