<div>
    @if($isOpen)
        <div class="notification is-warning is-light has-shadow"
             style="position: fixed; bottom: 0; left: 0; right: 0; z-index: 9999; margin-bottom: 0; border-top: 2px solid #dbaa09;">

            <div class="container">
                <div class="level">
                    <div class="level-left">
                        <div class="level-item">
                            <span class="icon is-large has-text-warning mr-3">
                                🍪
                            </span>
                            <p>
                                <strong>Message du Roi :</strong> Nous utilisons des cookies pour améliorer votre expérience à la Cour de Versailles.
                            </p>
                        </div>
                    </div>

                    <div class="level-right">
                        <div class="level-item">
                            <button wire:click="accept" class="button is-warning is-dark has-text-weight-bold">
                                J'accepte les décrets
                            </button>
                            <button wire:click="refuse" class="button is-danger is-dark has-text-weight-bold">
                                Je refuse les décrets
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    @endif
</div>
