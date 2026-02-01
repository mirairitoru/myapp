<?php

namespace App\Livewire\Posts;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Title("記事作成ページ")]
class CreatePost extends Component
{
    #[Validate("required", message: "タイトルは必ず入力してください")]
    #[Validate("min:3", message: "タイトルは3文字以上で入力してください")]
    public $title = "";

    #[Validate("required", message: "本文は必ず入力してください")]
    public $body = "";

    public function save() {
        $this->validate();

        Post::create([
            'title' => $this->title,
            'body' => $this->body,
            'user_id' => Auth::id()
        ]);

        $this->reset(['title', 'body']);
        session()->flash('status', '記事を投稿しました');

        // return $this->redirect('/posts', navigate: true);
    }

    public function render()
    {
        return view('livewire.posts.create-post');
    }
}
