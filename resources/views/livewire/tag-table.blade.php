<div class="box">
    <h3 class="title is-5">Gérer les Tags</h3>

    <form wire:submit.prevent="create" class="mb-5">
        <div class="field has-addons">
            <div class="control">
                <input class="input" type="text" wire:model="newName" placeholder="Nouveau tag...">
            </div>
            <div class="control">
                <div class="select">
                    <select wire:model="newColor">
                        <option value="is-primary">Vert</option>
                        <option value="is-info">Bleu</option>
                        <option value="is-warning">Jaune</option>
                        <option value="is-danger">Rouge</option>
                        <option value="is-dark">Noir</option>
                    </select>
                </div>
            </div>
            <div class="control">
                <button class="button is-primary">Ajouter</button>
            </div>
        </div>
    </form>

    <table class="table is-fullwidth is-striped">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Aperçu</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tags as $tag)
                <tr>
                    <td>{{ $tag->name }}</td>
                    <td><span class="tag {{ $tag->color }}">{{ $tag->name }}</span></td>
                    <td>
                        <button wire:click="$dispatch('edit-tag', { id: {{ $tag->id }} })" class="button is-small is-info is-outlined">
                            modifier
                        </button>

                        <button wire:click="delete({{ $tag->id }})" class="button is-small is-danger is-outlined">
                            supprimer
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @livewire('edit-tag')
</div>
