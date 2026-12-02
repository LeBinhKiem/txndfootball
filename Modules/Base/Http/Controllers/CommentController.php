<?php

namespace Modules\Base\Http\Controllers;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Modules\Base\Models\Comment;
use Modules\Base\Http\Requests\CommentRequest;
use Modules\Base\Models\MemberNotification;
use Modules\Products\Models\BLogs;
use Throwable;

class CommentController extends Controller
{

    public function comment(CommentRequest $request, $blogId)
    {
        $adminView = $request->routeIs('admin.comments.*');
        $author = $this->actor($adminView);
        $article = BLogs::published()->findOrFail($blogId, ['id', 'slug']);
        $data = $request->validated();
        $attachment = null;
        if ($request->hasFile('attachment')) {
            $attachment = $request->file('attachment')->store('comment-attachments', 'local');
            if (!$attachment) {
                $this->validationError($request, 'attachment', 'Không thể tải ảnh lên. Vui lòng thử lại.');
            }
        }

        try {
            $comment = DB::transaction(function () use ($article, $data, $attachment, $adminView, $author) {
                $parent = isset($data['parent_id'])
                    ? Comment::visible()->where('blog_id', $article->id)->lockForUpdate()->findOrFail($data['parent_id'])
                    : null;
                $comment = Comment::create([
                    'comment' => $data['comment'] ?? '',
                    'attachment' => $attachment,
                    'sticker' => $data['sticker'] ?? null,
                    'blog_id' => $article->id,
                    // Admin-authored comments use admin_id. Older schemas require a user_id value.
                    'user_id' => $adminView ? 0 : $author->id,
                    'admin_id' => $adminView ? $author->id : null,
                    'parent_id' => $parent->id ?? null,
                    'thread_id' => $parent->thread_id ?? $parent->id ?? null,
                ]);

                if ($parent && !$parent->isByAdmin() && $parent->user_id && !$parent->authoredBy($author)) {
                    MemberNotification::record($comment, $parent->user_id);
                }

                return $comment;
            }, 3);
        } catch (Throwable $error) {
            if ($attachment) {
                Storage::disk('local')->delete($attachment);
            }
            throw $error;
        }

        $url = Comment::discussionUrl($article, $adminView, $comment->id);
        $redirect = $comment->parent_id ? $url : Comment::discussionUrl($article, $adminView);

        return $this->saved($request, $url, $comment->parent_id ? 'Đã gửi phản hồi.' : 'Bình luận thành công', $redirect);
    }

    public function update(CommentRequest $request, $id)
    {
        $adminView = $request->routeIs('admin.comments.*');
        $actor = $this->actor($adminView);
        $comment = DB::transaction(function () use ($request, $id, $actor) {
            $comment = $this->commentForMutation($id);
            Gate::forUser($actor)->authorize('my-comment', $comment);
            abort_unless($comment->canEdit(), 403, site_t('Đã hết thời gian chỉnh sửa bình luận.'));
            $text = $request->validated()['comment'] ?? '';
            if ($text === '' && !$comment->attachment && !$comment->sticker) {
                $this->validationError($request, 'comment', 'Vui lòng nhập nội dung bình luận.');
            }
            $comment->update(['comment' => $text]);

            return $comment;
        }, 3);

        return $this->saved($request, Comment::discussionUrl($comment->blog, $adminView, $comment->id), 'Đã cập nhật bình luận.');
    }

    public function destroy(Request $request, $id)
    {
        $adminView = $request->routeIs('admin.comments.*');
        $actor = $this->actor($adminView);
        [$comment, $attachment] = DB::transaction(function () use ($id, $adminView, $actor) {
            $comment = $this->commentForMutation($id);
            if (!$adminView) {
                Gate::forUser($actor)->authorize('my-comment', $comment);
            }
            $attachment = $comment->attachment;
            if (Comment::where('parent_id', $id)->exists()) {
                DB::table('comment_reactions')->where('comment_id', $id)->delete();
                $comment->forceFill(['comment' => '', 'attachment' => null, 'sticker' => null, 'deleted_at' => now()])->save();
            } else {
                $comment->delete();
                $parentId = $comment->parent_id;
                while ($parentId) {
                    $parent = Comment::whereNotNull('deleted_at')->lockForUpdate()->find($parentId);
                    if (!$parent || Comment::where('parent_id', $parentId)->exists()) {
                        break;
                    }
                    $parent->delete();
                    $parentId = $parent->parent_id;
                }
            }

            return [$comment, $attachment];
        }, 3);
        if ($attachment) {
            Storage::disk('local')->delete($attachment);
        }

        $threadId = $comment->thread_id;
        $targetId = $threadId && Comment::whereKey($threadId)->exists() ? $threadId : null;
        $url = Comment::discussionUrl($comment->blog, $adminView, $targetId);

        return $this->saved($request, $url, 'Xóa bình luận thành công');
    }

    public function react(Request $request, $id)
    {
        $data = $request->validate(['reaction' => ['present', 'nullable', Rule::in(array_keys(Comment::REACTIONS))]]);
        $myReaction = $data['reaction'];
        $comment = DB::transaction(function () use ($id, $myReaction) {
            $comment = $this->publishedComment()->with('blog:id,slug')->lockForUpdate()->findOrFail($id);
            $member = ['comment_id' => $comment->id, 'user_id' => get_user_id()];

            if ($myReaction) {
                DB::table('comment_reactions')->upsert([$member + ['reaction' => $myReaction]], ['comment_id', 'user_id'], ['reaction']);
            } else {
                DB::table('comment_reactions')->where($member)->delete();
            }

            return $comment;
        }, 3);

        if ($request->expectsJson()) {
            $counts = Comment::reactionCounts([$comment->id])->get($comment->id, collect());
            return response()->json(['html' => view('base::layouts.includes.comment_reactions', [
                'comment' => $comment, 'counts' => $counts, 'myReaction' => $myReaction, 'canComment' => true,
            ])->render()]);
        }

        return redirect(Comment::discussionUrl($comment->blog, false, $comment->id));
    }

    public function attachment($id)
    {
        $comment = $this->publishedComment()->findOrFail($id, ['id', 'attachment']);
        $disk = Storage::disk('local');
        abort_unless($comment->attachment && $disk->exists($comment->attachment), 404);

        return $disk->response($comment->attachment, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-cache',
        ]);
    }

    private function saved(Request $request, string $url, string $message, ?string $redirect = null)
    {
        if ($request->expectsJson()) {
            return response()->json(['url' => $url]);
        }

        toastr()->success(site_t($message));

        return redirect($redirect ?? $url);
    }

    private function validationError(CommentRequest $request, string $field, string $message): void
    {
        throw ValidationException::withMessages([$field => site_t($message)])
            ->errorBag($request->route('id') ? 'commentEdit' : ($request->filled('parent_id') ? 'commentReply' : 'default'))
            ->redirectTo($request->validationRedirect());
    }

    private function publishedComment()
    {
        return Comment::visible()->whereHas('blog', static fn ($query) => $query->published());
    }

    private function actor(bool $adminView): Authenticatable
    {
        $actor = $adminView ? get_admin() : get_user();
        abort_unless($actor && $actor->status != 0, 403);

        return $actor;
    }

    private function commentForMutation($id): Comment
    {
        return $this->publishedComment()->with('blog:id,slug')->lockForUpdate()->findOrFail($id);
    }
}
