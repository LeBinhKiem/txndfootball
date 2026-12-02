<?php

namespace Modules\Base\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Modules\Products\Enums\ProductEnum;
use Modules\Products\Models\BLogs;
use Modules\Products\Models\Media;
use Modules\Products\Models\Products;

class MemberNotification extends Model
{
    protected $fillable = ['subject_type', 'subject_id', 'recipient_id'];

    public function subject()
    {
        return $this->morphTo();
    }

    public static function record(Model $subject, ?int $recipientId = null): void
    {
        self::firstOrCreate([
            'subject_type' => $subject->getMorphClass(),
            'subject_id' => $subject->getKey(),
        ], ['recipient_id' => $recipientId]);
    }

    public function scopeForMember(Builder $query, int $userId): Builder
    {
        return $query->where(static function ($audience) use ($userId) {
            $audience->whereNull('recipient_id')->orWhere('recipient_id', $userId);
        })->whereHasMorph('subject', [Comment::class, BLogs::class, Media::class, Products::class], static function ($subject, $type) {
            if ($type === Comment::class) {
                $subject->visible()->whereHas('blog', static fn ($blog) => $blog->published());
            } elseif ($type === BLogs::class) {
                $subject->published();
            } elseif ($type === Products::class) {
                $subject->where('status', ProductEnum::STATUS_ACTIVE);
            }
        })->whereNotIn('member_notifications.id', DB::table('member_notification_dismissals')
            ->where('user_id', $userId)->select('notification_id'));
    }

    public function scopeWithPreview(Builder $query): Builder
    {
        return $query->with(['subject' => static function (MorphTo $subject) {
            $subject->morphWith([Comment::class => ['user:id,name,full_name', 'adminAuthor:id,name', 'blog:id,title,slug']]);
        }]);
    }

    public static function reads(int $userId): QueryBuilder
    {
        return DB::table('member_notification_reads')->where('user_id', $userId);
    }

    public function scopeUnreadFor(Builder $query, int $userId): Builder
    {
        return $query->whereNotIn('member_notifications.id', self::reads($userId)->select('notification_id'));
    }

    public function scopeReadFor(Builder $query, int $userId): Builder
    {
        return $query->whereIn('member_notifications.id', self::reads($userId)->select('notification_id'));
    }

    public static function markRead(int $userId, Collection $ids): void
    {
        DB::table('member_notification_reads')->insertOrIgnore(self::memberRows($userId, $ids));
    }

    public static function dismiss(int $userId, Collection $ids): void
    {
        DB::table('member_notification_dismissals')->insertOrIgnore(self::memberRows($userId, $ids));
    }

    private static function memberRows(int $userId, Collection $ids): array
    {
        return $ids->map(static fn ($id) => ['user_id' => $userId, 'notification_id' => $id])->all();
    }

    public function destination(): ?string
    {
        $subject = $this->subject;
        switch ($this->subject_type) {
            case Comment::class:
                return $subject && $subject->blog ? Comment::discussionUrl($subject->blog, false, $subject->id) : null;
            case BLogs::class:
                return $subject ? route('get.blog.detail', $subject->slug) : null;
            case Media::class:
                return $subject ? route('get.media.show', $subject->id) : null;
            case Products::class:
                return $subject ? route('get.sell.detail', $subject->id) : null;
        }

        return null;
    }
}
