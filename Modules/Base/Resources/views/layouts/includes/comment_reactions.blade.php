@php
    $reactions = \Modules\Base\Models\Comment::REACTIONS;
    $selectedReaction = $reactions[$myReaction] ?? null;
    $totalReactions = $counts->sum('total');
    $reactionDescription = $counts->filter(static fn ($count) => isset($reactions[$count->reaction]))
        ->map(static fn ($count) => site_t($reactions[$count->reaction][1]) . ' ' . $count->total)->implode(' · ');
@endphp
<div class="article-comment-reactions" data-comment-reactions>
    @if($canComment)
        <form class="article-comment-reactions__form" method="post" action="{{ route('put.comments.reaction', $comment->id) }}"
              data-comment-form="reaction-{{ $comment->id }}" data-reaction-form>
            @csrf
            @method('PUT')
            <button class="article-comment-control" type="submit" name="reaction" value="{{ $selectedReaction ? '' : 'like' }}"
                    aria-pressed="{{ $selectedReaction ? 'true' : 'false' }}">
                @if($selectedReaction)<span aria-hidden="true">{{ $selectedReaction[0] }}</span>@endif
                {{ site_t($selectedReaction[1] ?? 'Thích') }}
            </button>
            <details class="article-comment-reactions__picker" data-comment-popover>
                <summary class="article-comment-icon" aria-label="{{ site_t('Chọn cảm xúc') }}" title="{{ site_t('Chọn cảm xúc') }}">
                    <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                </summary>
                <div class="article-comment-popover article-comment-emoji-picker">
                    @foreach($reactions as $reaction => [$symbol, $label])
                        <button type="submit" name="reaction" value="{{ $myReaction === $reaction ? '' : $reaction }}"
                                aria-pressed="{{ $myReaction === $reaction ? 'true' : 'false' }}"
                                aria-label="{{ site_t($label) }}" title="{{ site_t($label) }}">{{ $symbol }}</button>
                    @endforeach
                </div>
            </details>
        </form>
    @elseif(isset($loginUrl) && !$commentUser)
        <a class="article-comment-control" href="{{ $loginUrl }}">{{ site_t('Thích') }}</a>
    @endif
    @if($totalReactions)
        <span class="article-comment-reactions__count" title="{{ $reactionDescription }}" aria-label="{{ $reactionDescription }}">
            <span class="article-comment-reactions__icons" aria-hidden="true">
                @foreach($counts->take(3) as $count)
                    @if(isset($reactions[$count->reaction]))<span>{{ $reactions[$count->reaction][0] }}</span>@endif
                @endforeach
            </span>
            {{ $totalReactions }}
        </span>
    @endif
</div>
