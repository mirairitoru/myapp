<?php

namespace App\Livewire\Posts;

use App\Models\Post;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('記事詳細ページ')]
class ShowPost extends Component
{
    public Post $post;

    public function mount(Post $post) {
        $this->post = $post;
    }

    public function render()
    {
        return view('livewire.posts.show-post');
    }
}
