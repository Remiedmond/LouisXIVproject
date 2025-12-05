<div class="modal {{ $isOpen ? 'is-active' : '' }}">
    <div class="modal-background" wire:click="closeModal"></div>
    <div class="modal-card">
        <header class="modal-card-head">
            <p class="modal-card-title">Modifier le Tag</p>
            <button class="delete" aria-label="close" wire:click="closeModal"></button>
        </header>
        <section class="modal-card-body">
            <div class="field">
                <label class="label">Nom</label>
                <input class="input" wire:model="name" type="text">
            </div>
            <div class="field">
                <label class="label">Couleur</label>
                <div class="select is-fullwidth">
                    <select wire:model="color">
                        <option value="is-primary">Vert</option>
                        <option value="is-info">Bleu</option>
                        <option value="is-warning">Jaune</option>
                        <option value="is-danger">Rouge</option>
                        <option value="is-dark">Noir</option>
                    </select>
                </div>
            </div>
        </section>
        <footer class="modal-card-foot">
            <button class="button is-success" wire:click="update">Sauvegarder</button>
            <button class="button" wire:click="closeModal">Annuler</button>
        </footer>
    </div>
</div>
