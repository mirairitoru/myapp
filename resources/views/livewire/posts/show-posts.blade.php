<div class="space-y-4">
    <flux:heading size="xl" level="1" class="mb-5">全記事一覧ページ</flux:heading>
    <div class="flex justify-between items-center mb-6 gap-4">
        <flux:input wire:model.live="search" icon="magnifying-glass" class="w-64" placeholder="タイトル名で検索" />
        @auth
            <flux:button href="{{ route('posts.create') }}" wire:navigate variant="primary">
                新規作成
            </flux:button>
        @endauth
        <select wire:model.live="sort" class="border rounded p-2">
            <option value="new">新着順</option>
            <option value="old">古い順</option>
        </select>
    </div>
    @foreach ($posts as $post)
        <article class="p-4 shadow-lg">
            <a href="/posts/{{ $post->id }}">
                <flux:text class="mt-4">{{ $post->created_at->format('y/m/d H:i') }}</flux:text>
                <flux:heading size="lg" level="2">{{ $post->title }}</flux:heading>
                <flux:text class="mt-2">{{ Str::limit($post->body, 100) }}</flux:text>
                <flux:text class="mt-4">投稿者:{{ $post->user->name }}</flux:text>
            </a>
        </article>
    @endforeach

    {{ $posts->links() }}
</div>
