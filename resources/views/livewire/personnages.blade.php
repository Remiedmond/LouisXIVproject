<div> <div class="container">
        <div class="columns">

            @if(auth()->user() && auth()->user()->role === 'admin')
            <div class="column is-4">
                <div class="box">
                    <h2 class="title is-4">Ajouter un personnage</h2>

                    @if (session()->has('message'))
                        <div class="notification is-success is-light">
                            {{ session('message') }}
                        </div>
                    @endif

                    <form wire:submit.prevent="save">

                        <div class="field">
                            <label class="label">Nom</label>
                            <input class="input" type="text" wire:model="nom" placeholder="Louis XXX">
                            @error('nom')
                                <p class="help is-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="label">Biographie</label>
                            <textarea class="textarea" wire:model="biographie" placeholder="Louis XXX était un charmant Roi qui a vaincu les intelligences artificielles durant son règne (court) de 14 jours"></textarea>
                            @error('biographie')
                                <p class="help is-danger">{{ $message }}</p>
                            @enderror
                        </div>


                        <div class="field">
                            <label class="label">Portrait (Image)</label>
                            <div class="file has-name is-fullwidth">
                                <label class="file-label">
                                    <input class="file-input" type="file" wire:model="photo">
                                    <span class="file-cta">
                                        <span class="file-label">Choisir une image...</span>
                                    </span>
                                </label>
                            </div>
                            @if ($photo)
                                <img src="{{ $photo->temporaryUrl() }}" class="image is-128x128 mt-2" style="object-fit: cover; object-position: center 20%;">
                            @endif
                        </div>

                        <div class="columns">
                            <div class="column">
                                <label class="label">Dates</label>
                                <input class="input" type="text" wire:model="dates" placeholder="????-????">
                            </div>
                            <div class="column">
                                <label class="label">Rôle</label>
                                <input class="input" type="text" wire:model="role" placeholder="Prince">
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Père</label>
                            <div class="select is-fullwidth">
                                <select wire:model="pere_id">
                                    <option value="">Inconnu</option>
                                    @foreach($personnages as $p)
                                        <option value="{{ $p->id }}">{{ $p->nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Mère</label>
                            <div class="select is-fullwidth">
                                <select wire:model="mere_id">
                                    <option value="">Inconnue</option>
                                    @foreach($personnages as $p)
                                        <option value="{{ $p->id }}">{{ $p->nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Étiquettes</label>
                            <div class="select is-multiple is-fullwidth">
                                <select wire:model="selectedTags" multiple size="4">
                                    @foreach($allTags as $tag)
                                        <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="field mt-4">
                            <button class="button is-primary is-fullwidth">Enregistrer</button>
                        </div>

                    </form>
                </div>
            </div>
            @endif

            <div class="column {{ (auth()->user() && auth()->user()->role === 'admin') ? 'is-8' : 'is-12' }}">

                <div class="level">
                    <div class="level-left">
                        <h1 style="color :beige; font-size: 2rem; font-weight: 600; line-height: 1.125;">Galerie Royale</h1>
                    </div>
                    <div class="level-right">
                        <div class="select">
                            <select wire:model.live="filterTag">
                                <option value="">Tous les personnages</option>
                                @foreach($allTags as $t)
                                    <option value="{{ $t->id }}">Filtrer par {{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="columns is-multiline">
                    @foreach($personnages as $perso)
                        <div class="column is-6-tablet is-4-desktop">
                            <div class="card">
                                <a href="/personnages/{{ $perso->id }}">
                                    <div class="card-image">
                                        <figure class="image is-4by3">
                                            @if($perso->image_path)
                                                <img src="{{ asset('storage/'.$perso->image_path) }}" alt="{{ $perso->nom }}" style="object-fit: cover; object-position: center 20%;">
                                            @else
                                                <div class="has-background-grey-lighter is-flex is-justify-content-center is-align-items-center" style="height: 100%; min-height: 200px;">
                                                    <span class="has-text-grey">Pas de portrait</span>
                                                </div>
                                            @endif
                                        </figure>
                                    </div>
                                    <div class="card-content">
                                        <p class="title is-5  mb-1">{{ $perso->nom }}</p>
                                        <p class="subtitle pt-5 is-7 mb-3">{{ $perso->dates }} - {{ $perso->role }}</p>

                                        <div class="content is-small mb-2">
                                            @if($perso->pere)
                                                <span class="tag is-info is-light">Père: {{ $perso->pere->nom }}</span>
                                            @endif
                                            @if($perso->mere)
                                                <span class="tag is-danger is-light">Mère: {{ $perso->mere->nom }}</span>
                                            @endif
                                        </div>

                                        <div class="tags">
                                            @foreach($perso->tags as $tag)
                                                <span class="tag {{ $tag->color }} is-light">{{ $tag->name }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </a>

                                @if(auth()->user() && auth()->user()->role === 'admin')
                                    <div class="card-footer">
                                        <a href="#"
                                        wire:click.prevent="$dispatch('edit-personnage', { id: {{ $perso->id }} })"
                                        class="card-footer-item has-text-info">
                                            Modifier
                                        </a>

                                        <a href="#"
                                        wire:click.prevent="supprime({{ $perso->id }})"
                                        wire:confirm="Voulez-vous vraiment supprimer {{ $perso->nom }} ?"
                                        class="card-footer-item has-text-danger">
                                            Supprimer
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
@livewire('edit-personnage')
</div>
