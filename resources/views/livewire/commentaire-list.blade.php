<div class="mt-5">
    <h3 class="title is-5">Commentaires ({{ $commentaires->count() }})</h3>

    @foreach($commentaires as $comment)
        <article class="media box">
            <div class="media-content">
                <div class="content">
                    <p>
                        <strong>{{ $comment->user->name }}</strong>
                        <small class="has-text-grey ml-2">{{ $comment->created_at->diffForHumans() }}</small>
                        <br>
                        {{ $comment->body }}
                    </p>
                </div>
            </div>

            @if(auth()->check() && (auth()->user()->role === 'admin' || auth()->id() === $comment->user_id))
                <div class="media-right">
                    <button wire:click="delete({{ $comment->id }})" class="delete"></button>
                </div>
            @endif
        </article>
    @endforeach

    @if($commentaires->isEmpty())
        <p class="has-text-grey is-italic">Soyez le premier à commenter ce personnage historique.</p>
    @endif
</div>
