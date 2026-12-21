<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['extra' => 'array', 'published_at' => 'datetime', 'is_notice' => 'boolean', 'is_secret' => 'boolean', 'is_featured' => 'boolean'];

    public function board(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Board::class);
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Post::class, 'parent_id');
    }

    public function attachments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Attachment::class)->orderBy('sort_order');
    }

    private const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];

    public function isImage(Attachment $file): bool
    {
        return in_array(strtolower(pathinfo($file->path, PATHINFO_EXTENSION)), self::IMAGE_EXTENSIONS, true);
    }

    /**
     * List thumbnail: first image attachment, else first <img> in the content,
     * else a YouTube thumbnail for an embedded video (like Gnuboard's get_list_thumbnail).
     */
    public function thumbnailUrl(bool $fallback = true): ?string
    {
        $file = $this->attachments->first(fn (Attachment $a) => $this->isImage($a));
        if ($file) {
            return $file->url();
        }
        if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', (string) $this->content, $m)) {
            return html_entity_decode($m[1]);
        }
        if ($id = $this->youtubeId()) {
            return "https://img.youtube.com/vi/{$id}/hqdefault.jpg";
        }

        return $fallback ? '/img/no_img.png' : null;
    }

    /**
     * YouTube video id for video posts. The old uaim_youtube skin stored just
     * the bare 11-character id in the content; also accept full YouTube URLs.
     */
    public function youtubeId(): ?string
    {
        $content = trim(strip_tags((string) $this->content));
        if ($this->board?->skin === 'uaim_youtube' && preg_match('/^[\w-]{11}$/', $content)) {
            return $content;
        }
        $haystack = $this->content.' '.$this->link1.' '.$this->link2;
        if (preg_match('#(?:youtube(?:-nocookie)?\.com/(?:embed/|shorts/|watch\?(?:.*&)?v=)|youtu\.be/)([\w-]{11})#', $haystack, $m)) {
            return $m[1];
        }

        return null;
    }
}
