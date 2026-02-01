<?php

namespace App\Livewire\Posts;

use App\Models\Post;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout("livewire.posts.guest")]
#[Title("全記事一覧ページ")]
class ShowPosts extends Component
{
    use WithPagination;

    #[Url]
    public $search = "";

    #[Url]
    public string $sort = 'new';

    public function updatedSearch(){
        $this->resetPage();
    }

    public function updatedSort(){
        $this->resetPage();
    }

    public function render()
    {
        $query = Post::with('user')
            ->where('title', 'like', '%'. $this->search .'%');

        match($this->sort){
            'new' => $query->orderBy('created_at', 'desc'),
            'old' => $query->orderBy('created_at', 'asc'),
            default => $query->orderBy('created_at', 'desc'),
        };
            
        return view('livewire.posts.show-posts', [
            'posts' => $query->paginate(10),
        ]);
    }
}
