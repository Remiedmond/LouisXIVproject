<div class="container">

    @if(auth()->user()->role === 'admin')
        <div class="box has-background-warning-light mb-6">
            <h2 class="title is-4">Rédiger un nouveau décret</h2>

            @if (session()->has('message'))
                <div class="notification is-success">
                    {{ session('message') }}
                </div>
            @endif

            <form wire:submit.prevent="create">
                <div class="field">
                    <label class="label">Titre du décret</label>
                    <div class="control">
                        <input class="input" type="text" wire:model="title" placeholder="Retournez travaillez...">
                    </div>
                    @error('title') <span class="has-text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label">Contenu</label>
                    <div class="control">
                        <textarea class="textarea" wire:model="body" placeholder="Détails du décret..."></textarea>
                    </div>
                    @error('body') <span class="has-text-danger">{{ $message }}</span> @enderror
                </div>

                <button class="button is-warning is-dark">Proclamer</button>
            </form>
        </div>
    @endif


    <h1 class="title is-3 has-text-centered mb-5">Décrets du Royaume</h1>

    @foreach($decrees as $decree)
        <div class="card mb-4">
            <div class="card-content">
                <div class="media">
                    <div class="media-content">
                        <p class="title is-4">{{ $decree->title }}</p>
                        <p class="subtitle is-6 has-text-grey">
                            Publié le {{ $decree->created_at->format('d/m/1645 à H:i') }}
                        </p>
                    </div>
                </div>

                <div class="content">
                    {{ $decree->body }}
                </div>
            </div>

            @if(auth()->user()->role === 'admin')
                <footer class="card-footer">
                    <a href="#" wire:click.prevent="delete({{ $decree->id }})" class="card-footer-item has-text-danger">
                        Supprimer le décret
                    </a>
                </footer>
            @endif
        </div>
    @endforeach

    @if($decrees->isEmpty())
        <div class="notification is-info is-light has-text-centered">
            Aucun décret n'a été publié pour le moment. Le Roi se repose.
        </div>
    @endif

</div>
