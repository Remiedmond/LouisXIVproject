<div>
    <h3 class="title is-4">{{ $count ?? 0 }}</h3>
    <div class="buttons is-centered">
        <button wire:click="increment" class="button is-success">Ajouter (+)</button>
        <button wire:click="decrement" class="button is-danger">Retirer (-)</button>
    </div>
</div>
