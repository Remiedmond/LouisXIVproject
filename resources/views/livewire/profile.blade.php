
<div class="columns is-centered">
    <div class="column is-8">

        <div class="box" style="margin:3rem;">
            <h2 class="title is-4">Mes Informations</h2>

            @if (session()->has('message'))
                <div class="notification is-success is-light">
                    {{ session('message') }}
                </div>
            @endif

            <form wire:submit.prevent="save">

                <div class="columns">
                    <div class="column">
                        <div class="field">
                            <label class="label">Nom complet</label>
                            <div class="control">
                                <input class="input" type="text" wire:model="name">
                            </div>
                            @error('name') <span class="has-text-danger is-size-7">{{ $message }}</span> @enderror
                        </div>

                        <div class="field">
                            <label class="label">Email</label>
                            <div class="control">
                                <input class="input" type="email" wire:model="email">
                            </div>
                            @error('email') <span class="has-text-danger is-size-7">{{ $message }}</span> @enderror
                        </div>
                        <div style="display: flex; justify-content:center; align-items:center; align-content: center; margin-top: 2rem;">
                            <img src="/img/Couronne.png" style="width:40%;" >
                        </div>
                    </div>

                    <div class="column">
                        <div class="field">
                            <label class="label">Entreprise / Royaume</label>
                            <div class="control">
                                <input class="input" type="text" wire:model="company">
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Poste / Titre</label>
                            <div class="control">
                                <input class="input" type="text" wire:model="job">
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Téléphone</label>
                            <div class="control">
                                <input class="input" type="text" wire:model="phone">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="field mt-4">
                    <div class="control has-text-right">
                        <span wire:loading class="has-text-grey mr-3">Sauvegarde en cours...</span>

                        <button type="submit" class="button is-primary">
                            Mettre à jour
                        </button>
                    </div>
                </div>

            </form>
        </div>

    </div>
</div>

