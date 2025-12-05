<div>
    <div class="hero is-primary is-small mb-5">
        <div class="hero-body">
            <div class="container">
                <div class="columns is-vcentered">

                    <div class="column is-narrow">
                        <figure class="image is-128x128">
                            @if($personnage->image_path)
                                <img class="is-rounded" src="{{ asset('storage/'.$personnage->image_path) }}" style="object-fit: cover; border: 4px solid white;">
                            @else
                                <div class="has-background-grey-lighter is-rounded" style="width:128px; height:128px; display:flex; align-items:center; justify-content:center; border: 4px solid white;">
                                    <span class="has-text-grey">?</span>
                                </div>
                            @endif
                        </figure>
                    </div>

                    <div class="column">
                        <h1 class="title is-2">
                            {{ $personnage->nom }}
                        </h1>
                        <p class="subtitle is-4">
                            {{ $personnage->role ?? 'Sujet du Rok' }}
                            <span class="is-size-6 is-italic ml-2">({{ $personnage->dates ?? 'Dates inconnues' }})</span>
                        </p>

                        <div class="tags">
                            @foreach($personnage->tags as $tag)
                                <span class="tag {{ $tag->color }} is-medium">{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    </div>
                    @livewire('like-button', ['personnage' => $personnage])

                    <div class="column is-narrow">
                        <a href="{{ route('arbre', ['id' => $personnage->id]) }}" class="button is-white has-text-primary is-medium">
                             Voir l'Arbre
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="columns">

            <div class="column is-8">

                <div class="box">
                    <h3 class="title is-4">Biographie</h3>
                    <div class="content">
                        @if($personnage->biographie)
                            <p style="white-space: pre-line;">{{ $personnage->biographie }}</p>
                        @else
                            <p class="has-text-grey is-italic">Aucune biographie disponible pour ce personnage.</p>
                        @endif
                    </div>
                </div>

                <div class="box">
                    <h3 class="title is-4"> Parents</h3>
                    <div class="columns">
                        <div class="column">
                            @if($personnage->pere)
                                <a href="{{ route('infos', $personnage->pere->id) }}">
                                    <div class="media box has-background-info-light">
                                        <div class="media-left">
                                            <figure class="image is-48x48">
                                                @if($personnage->pere->image_path)
                                                    <img class="is-rounded" src="{{ asset('storage/'.$personnage->pere->image_path) }}" style="object-fit:cover">
                                                @else
                                                    <div class="has-background-grey-lighter is-rounded" style="width:48px;height:48px"></div>
                                                @endif
                                            </figure>
                                        </div>
                                        <div class="media-content">
                                            <p class="title is-6">{{ $personnage->pere->nom }}</p>
                                            <p class="subtitle is-7">Père</p>
                                        </div>
                                    </div>
                                </a>
                            @else
                                <div class="notification is-light">Père inconnu</div>
                            @endif
                        </div>

                        <div class="column">
                            @if($personnage->mere)
                                <a href="{{ route('infos', $personnage->mere->id) }}">
                                    <div class="media box has-background-danger-light">
                                        <div class="media-left">
                                            <figure class="image is-48x48">
                                                @if($personnage->mere->image_path)
                                                    <img class="is-rounded" src="{{ asset('storage/'.$personnage->mere->image_path) }}" style="object-fit:cover">
                                                @else
                                                    <div class="has-background-grey-lighter is-rounded" style="width:48px;height:48px"></div>
                                                @endif
                                            </figure>
                                        </div>
                                        <div class="media-content">
                                            <p class="title is-6">{{ $personnage->mere->nom }}</p>
                                            <p class="subtitle is-7">Mère</p>
                                        </div>
                                    </div>
                                </a>
                            @else
                                <div class="notification is-light">Mère inconnue</div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            <div class="column is-4">

                <div class="card mb-5">
                    <header class="card-header">
                        <p class="card-header-title"> Enfants ({{ $personnage->tous_les_enfants->count() }})</p>
                    </header>
                    <div class="card-content">
                        @forelse($personnage->tous_les_enfants as $enfant)
                            <a href="{{ route('infos', $enfant->id) }}" class="media mb-2">
                                <div class="media-left">
                                    <figure class="image is-32x32">
                                         @if($enfant->image_path)
                                            <img class="is-rounded" src="{{ asset('storage/'.$enfant->image_path) }}" style="object-fit:cover">
                                        @else
                                            <div class="has-background-grey-lighter is-rounded" style="width:32px;height:32px"></div>
                                        @endif
                                    </figure>
                                </div>
                                <div class="media-content">
                                    <p class="is-size-7 has-text-weight-bold">{{ $enfant->nom }}</p>
                                </div>
                            </a>
                        @empty
                            <p class="is-size-7 has-text-grey">Pas d'enfants connus.</p>
                        @endforelse
                    </div>
                </div>

                <div class="card">
                    <header class="card-header">
                        <p class="card-header-title"> Fratrie ({{ $personnage->fratrie->count() }})</p>
                    </header>
                    <div class="card-content">
                        @forelse($personnage->fratrie as $frere)
                            <a href="{{ route('infos', $frere->id) }}" class="media mb-2">
                                <div class="media-left">
                                    <figure class="image is-32x32">
                                        @if($frere->image_path)
                                            <img class="is-rounded" src="{{ asset('storage/'.$frere->image_path) }}" style="object-fit:cover">
                                        @else
                                            <div class="has-background-grey-lighter is-rounded" style="width:32px;height:32px"></div>
                                        @endif
                                    </figure>
                                </div>
                                <div class="media-content">
                                    <p class="is-size-7 has-text-weight-bold">{{ $frere->nom }}</p>
                                </div>
                            </a>
                        @empty
                            <p class="is-size-7 has-text-grey">Fils/Fille unique (ou données manquantes).</p>
                        @endforelse
                    </div>
                </div>
                <div class="box mt-5">
                    <h3 class="title is-4"> Discussions</h3>

                    @auth
                        @livewire('commentaire-form', ['personnageId' => $personnage->id])
                    @else
                        <div class="notification is-warning is-light">
                            <a href="{{ route('login') }}">Connectez-vous</a> pour participer aux débats de la Cour.
                        </div>
                    @endauth

                    @livewire('commentaire-list', ['personnageId' => $personnage->id])
                </div>

            </div>
        </div>
    </div>
</div>
