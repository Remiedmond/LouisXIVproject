<div class="box has-background-light">
    @if(session()->has('message'))
        <div class="notification is-success is-light is-small">{{ session('message') }}</div>
    @endif

    <form wire:submit.prevent="save">
        <div class="field">
            <div class="control">
                <textarea class="textarea" wire:model="body" placeholder="Votre avis sur ce personnage..." rows="2"></textarea>
            </div>
            @error('body') <span class="has-text-danger is-size-7">{{ $message }}</span> @enderror
        </div>
        <div class="has-text-right">
            <button class="button is-info is-small">Publier</button>
        </div>
    </form>
</div>
