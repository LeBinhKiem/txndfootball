<?php

namespace Modules\Base\Models;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Accounts\Models\Admins;
use Modules\Products\Models\BLogs;

class Comment extends Model
{
    public const THREADS_PER_PAGE = 5;
    public const EDIT_MINUTES = 15;
    public const REACTIONS = [
        'like' => ['👍', 'Thích'],
        'love' => ['❤️', 'Yêu thích'],
        'care' => ['🤗', 'Quan tâm'],
        'haha' => ['😆', 'Haha'],
        'wow' => ['😮', 'Wow'],
        'sad' => ['😢', 'Buồn'],
        'angry' => ['😡', 'Phẫn nộ'],
    ];
    public const STICKERS = [
        'cheer' => ['🙌', 'Cổ vũ'],
        'goal' => ['⚽', 'Bóng đá'],
        'heart' => ['💙', 'Trái tim xanh'],
        'champion' => ['🏆', 'Cúp vô địch'],
        'fire' => ['🔥', 'Ngọn lửa'],
        'clap' => ['👏', 'Vỗ tay'],
    ];

    protected $fillable = [
        'comment', 'user_id', 'admin_id', 'blog_id', 'parent_id', 'thread_id', 'attachment', 'sticker',
    ];

    protected $casts = ['deleted_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function adminAuthor()
    {
        return $this->belongsTo(Admins::class, 'admin_id');
    }

    public function isByAdmin(): bool
    {
        return $this->admin_id !== null;
    }

    public function authoredBy(Authenticatable $actor): bool
    {
        if ($this->isByAdmin()) {
            return $actor instanceof Admins && (int) $actor->getAuthIdentifier() === (int) $this->admin_id;
        }

        return $actor instanceof User && (int) $actor->getAuthIdentifier() === (int) $this->user_id;
    }

    public function authorName(): string
    {
        if ($this->isByAdmin()) {
            return ($this->adminAuthor->name ?? '') ?: site_t('Quản trị viên');
        }

        return ($this->user->full_name ?? '') ?: ($this->user->name ?? site_t('Thành viên'));
    }

    public function blog()
    {
        return $this->belongsTo(BLogs::class);
    }

    public function replies()
    {
        return $this->hasMany(self::class, 'thread_id')->orderBy('id');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->whereNull('deleted_at');
    }

    public static function reactionCounts(array $ids): Collection
    {
        return DB::table('comment_reactions')->whereIntegerInRaw('comment_id', $ids)
            ->selectRaw('comment_id, reaction, COUNT(*) AS total')->groupBy('comment_id', 'reaction')
            ->orderByDesc('total')->orderBy('reaction')->get()->groupBy('comment_id');
    }

    public function editDeadline(): ?Carbon
    {
        return $this->created_at ? $this->created_at->copy()->addMinutes(self::EDIT_MINUTES) : null;
    }

    public function canEdit(): bool
    {
        $deadline = $this->editDeadline();

        return !$this->deleted_at && $deadline && $deadline->isFuture();
    }

    public function threadPage(): int
    {
        $newerThreads = self::where('blog_id', $this->blog_id)->whereNull('thread_id')
            ->where('id', '>', $this->thread_id ?? $this->id)->count();

        return intdiv($newerThreads, self::THREADS_PER_PAGE) + 1;
    }

    public static function discussionUrl(BLogs $article, bool $adminView = false, ?int $id = null, array $query = []): string
    {
        $parameters = $adminView ? ['id' => $article->id] : ['slug' => $article->slug];
        if ($id !== null) {
            $parameters['comment'] = $id;
        }

        return route($adminView ? 'get.blog.preview' : 'get.blog.detail', $parameters + $query)
            . ($id === null ? '#comments' : '#comment-' . $id);
    }
}
