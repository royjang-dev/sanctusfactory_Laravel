<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Board;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Port of bbs/board.php (list + view) for the U-AIM board skins. */
class BoardController extends Controller
{
    /** board slug => [banner title, nav key]. */
    private const META = [
        'activity' => ['Family', 'family.activity'],
        'papers' => ['Publications', 'publications.papers'],
        'media' => ['NEWS', 'news'],
        'demovideo' => ['Research', 'research.demovideo'],
        'project' => ['Research', 'research.projects'],
        'project_2' => ['Research', 'research.projects'],
        'inter_conferences' => ['Publications', 'publications'],
    ];

    public function show(Request $request, Board $board)
    {
        abort_unless($board->canRead($request->user()), 403);

        $category = trim((string) $request->query('category', '')) ?: null;
        $posts = $board->posts()->with('attachments')->whereNull('parent_id')
            ->when(! $request->user(), fn ($q) => $q->where('is_secret', false))
            ->when($category, fn ($q) => $q->where('category', $category))
            ->orderByDesc('is_notice')->orderByDesc('published_at')->orderByDesc('id')
            ->paginate($board->per_page ?: 15)->withQueryString();
        $posts->getCollection()->each->setRelation('board', $board);

        [$title, $nav] = self::META[$board->slug] ?? [$board->name, ''];
        if ($board->slug === 'project' && $category) {
            $nav .= str_starts_with($category, 'Current') ? '.current' : '.completed';
        }

        return view('boards.list', $this->common($board) + [
            'posts' => $posts, 'title' => $title, 'nav' => $nav,
            'heading' => $board->skin === 'uaim_basic' ? ($category ?: 'Projects') : ($board->slug === 'media' ? 'News' : $board->name),
            'columns' => 4,
        ]);
    }

    public function post(Request $request, Board $board, Post $post)
    {
        abort_unless($board->canRead($request->user()), 403);
        abort_if($post->board_id !== $board->id || $post->parent_id !== null, 404);
        abort_if($post->is_secret && ! $request->user(), 403);

        $key = 'viewed_post_'.$post->id;
        if (! $request->session()->has($key)) {
            $post->increment('views');
            $request->session()->put($key, true);
        }

        $post->setRelation('board', $board);
        $files = $post->attachments;
        $siblings = $board->posts()->whereNull('parent_id')->select('id', 'title', 'published_at');
        [$title, $nav] = self::META[$board->slug] ?? [$board->name, ''];

        return view('boards.post', $this->common($board) + [
            'post' => $post, 'title' => $title, 'nav' => $nav,
            'files' => $files,
            'images' => $files->filter(fn ($f) => $post->isImage($f)),
            'prev' => (clone $siblings)->where('published_at', '>', $post->published_at)->orderBy('published_at')->first(),
            'next' => (clone $siblings)->where('published_at', '<', $post->published_at)->orderByDesc('published_at')->first(),
        ]);
    }

    public function download(Request $request, Board $board, Post $post, Attachment $attachment)
    {
        abort_unless($board->canRead($request->user()), 403);
        abort_if($attachment->post_id !== $post->id || $post->board_id !== $board->id, 404);
        abort_unless(Storage::disk('uploads')->exists($attachment->path), 404);

        $attachment->increment('downloads');

        return Storage::disk('uploads')->download($attachment->path, $attachment->original_name);
    }

    private function common(Board $board): array
    {
        $skin = $board->skin ?: 'uaim_basic';

        return [
            'board' => $board, 'skin' => $skin,
            'subTitle' => $board->slug === 'media' ? 'News' : $board->name,
        ];
    }
}
