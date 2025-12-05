<button wire:click="toggleLike" class="button {{ $isLiked ? 'is-danger' : 'is-white' }}">
    <span class="icon is-small">
        <i class="{{ $isLiked ? 'fas' : 'far' }} fa-heart"></i>
    </span>
    <span>
        {{ $count }} {{ Str::plural('J\'aime', $count) }}
    </span>
</button>
