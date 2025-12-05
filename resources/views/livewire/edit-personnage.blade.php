<div class="modal {{ $isOpen ? 'is-active' : '' }}">
    <div class="modal-background" wire:click="closeModal"></div>
    <div class="modal-card">

        <header class="modal-card-head">
            <p class="modal-card-title">Modifier {{ $nom }}</p>
            <button class="delete" aria-label="close" wire:click="closeModal"></button>
        </header>

        <section class="modal-card-body">
            <form wire:submit.prevent="update">

                <div class="field">
                    <label class="label">Nom</label>
                    <input class="input" type="text" wire:model="nom">
                    @error('nom') <span class="has-text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label">Biographie</label>
                    <textarea class="textarea" wire:model="biographie"></textarea>
                    @error('biographie') <span class="has-text-danger">{{ $message }}</span> @enderror
                </div>
                
                <div class="field">
                    <label class="label">Dates</label>
                    <input class="input" type="text" wire:model="dates" placeholder="????-????">
                @error('dates') <span class="has-text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label">Rôle</label>
                    <input class="input" type="text" wire:model="role" placeholder="Prince">
                @error('role') <span class="has-text-danger">{{ $message }}</span> @enderror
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

                <div class="field">
                    <label class="label">Portrait</label>

                    <div class="columns is-vcentered">
                        <div class="column">
                            <div class="file has-name is-warning">
                                <label class="file-label">
                                    <input class="file-input" type="file" wire:model="photo">
                                    <span class="file-cta">
                                        <span class="file-icon"><i class="fas fa-upload"></i></span>
                                        <span class="file-label">Changer l'image...</span>
                                    </span>
                                </label>
                            </div>
                            <div wire:loading wire:target="photo" class="has-text-grey is-size-7 mt-1">
                                Chargement de l'image...
                            </div>
                            @error('photo') <span class="has-text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="column is-narrow">
                            <figure class="image is-96x96">

                                @if ($photo)
                                    <img class="is-rounded" src="{{ $photo->temporaryUrl() }}" style="object-fit: cover; height: 100%;">

                                @elseif ($oldImage)
                                    <img class="is-rounded" src="{{ asset('storage/'.$oldImage) }}" style="object-fit: cover; height: 100%;">

                                @else
                                    <div class="has-background-grey-lighter is-rounded" style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                                        <span>?</span>
                                    </div>
                                @endif

                            </figure>
                        </div>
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

            </form>
        </section>

        <footer class="modal-card-foot">
            <button class="button is-success" wire:click="update" wire:loading.attr="disabled">
                Enregistrer
            </button>
            <button class="button" wire:click="closeModal">Annuler</button>
        </footer>
    </div>
</div>
