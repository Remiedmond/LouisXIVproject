<div>
    <div class="container is-max-widescreen">

        <div class="columns is-multiline">
            @foreach($personnages as $p)
                <div class="column is-4-desktop is-6-tablet" wire:key="perso-{{ $p->id }}">

                    <a href="{{ route('infos', $p->id) }}" >
                        <div class="card-image" >
                            <figure class="image is-4by3">
                                @if($p->image_path)
                                    <img src="{{ asset('storage/'.$p->image_path) }}" alt="{{ $p->nom }}" style="object-fit: cover; object-position: center 20%; border-radius: 8px 8px 0 0;">
                                @else
                                    <div class="has-background-grey-lighter is-flex is-align-items-center is-justify-content-center" style="height: 100%; min-height: 250px;">
                                        <span class="has-text-grey-light is-size-1">⚜️</span>
                                    </div>
                                @endif
                            </figure>
                        </div>
                        <div class="card-content">
                            <p class="title is-4 royal-font has-text-white">{{ $p->nom }}</p>
                            <p class="subtitle is-6 has-text-white">{{ $p->role }}</p>

                            <div class="tags">
                                @if($p->pere) <span class="tag is-light">Fils/Fille de {{ $p->pere->nom }}</span> @endif
                                @if($p->mere) <span class="tag is-light">Fils/Fille de {{ $p->mere->nom }}</span> @endif
                            </div>
                        </div>
                    </a>

                </div>
            @endforeach
        </div>

        @if($limit < $total)
            <div x-intersect="$wire.loadMore()" class="has-text-centered p-6">
                <span class="icon is-large has-text-warning">
                    <i class="fas fa-spinner fa-pulse fa-2x"></i>
                </span>
                <p class="has-text-white mt-2">Chargement de la suite de la cour...</p>
            </div>
        @endif

    </div>
</div>
