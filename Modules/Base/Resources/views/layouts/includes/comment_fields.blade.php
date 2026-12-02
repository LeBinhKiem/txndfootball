@php
    $fieldError = $fieldErrors->first();
    $stickers = \Modules\Base\Models\Comment::STICKERS;
    $stickerValue = isset($stickerValue) && is_string($stickerValue) && isset($stickers[$stickerValue]) ? $stickerValue : '';
@endphp
@if(isset($composerAvatar))
    <img class="article-comment__avatar" src="{{ $composerAvatar }}" alt="" width="40" height="40"
         loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ $avatarFallback }}';">
@endif
<div class="article-comment-form__body">
    <div class="article-comment-form__input">
        <label class="visually-hidden" for="{{ $fieldId }}">{{ $fieldLabel }}</label>
        <textarea id="{{ $fieldId }}" name="comment" rows="1" maxlength="1000" placeholder="{{ $fieldLabel }}"
                  aria-describedby="{{ $fieldId }}-error" @if($requiresText ?? false) required @endif
                  @if($fieldError) aria-invalid="true" @endif>{{ is_string($fieldValue) ? $fieldValue : '' }}</textarea>
        <div class="article-comment-form__tools">
            <details data-comment-popover data-enhance-comment hidden>
                <summary class="article-comment-icon" aria-label="{{ site_t('Chèn emoji') }}" title="{{ site_t('Chèn emoji') }}">
                    <i class="fa-regular fa-face-smile" aria-hidden="true"></i>
                </summary>
                <div class="article-comment-popover article-comment-emoji-picker">
                    @foreach(['😀', '😂', '😍', '😮', '😢', '👍', '❤️', '💙', '🔥', '🙌', '⚽', '🎉'] as $emoji)
                        <button type="button" data-emoji="{{ $emoji }}">{{ $emoji }}</button>
                    @endforeach
                </div>
            </details>
            @if($allowMedia)
                <input class="visually-hidden article-comment-file" id="file-{{ $fieldId }}" name="attachment" type="file"
                       accept="image/jpeg,image/png,image/webp,image/gif" aria-label="{{ site_t('Đính kèm ảnh') }}">
                <label class="article-comment-icon" for="file-{{ $fieldId }}" title="{{ site_t('Đính kèm ảnh') }}" data-comment-photo>
                    <i class="fa-solid fa-camera" aria-hidden="true"></i>
                </label>
                <button class="article-comment-icon article-comment-form__gif" type="button" data-comment-gif data-enhance-comment hidden
                        aria-label="{{ site_t('Tải ảnh GIF lên') }}" title="{{ site_t('Tải ảnh GIF lên') }}"><span>GIF</span></button>
                <details data-comment-popover data-enhance-comment hidden>
                    <summary class="article-comment-icon" aria-label="{{ site_t('Chọn sticker') }}" title="{{ site_t('Chọn sticker') }}">
                        <i class="fa-solid fa-note-sticky" aria-hidden="true"></i>
                    </summary>
                    <div class="article-comment-popover article-comment-emoji-picker article-comment-sticker-picker">
                        @foreach($stickers as $key => [$symbol, $label])
                            <button type="button" data-sticker="{{ $key }}" aria-label="{{ site_t($label) }}" title="{{ site_t($label) }}">{{ $symbol }}</button>
                        @endforeach
                    </div>
                </details>
                <input type="hidden" name="sticker" value="{{ $stickerValue }}">
            @else
                <button type="button" class="article-comment-control" data-cancel-edit data-enhance-comment hidden>{{ site_t('Hủy') }}</button>
            @endif
            <button class="article-comment-icon article-comment-form__submit" type="submit" aria-label="{{ $submitLabel }}" title="{{ $submitLabel }}">
                <i class="fa-solid {{ $submitIcon ?? 'fa-paper-plane' }}" aria-hidden="true"></i>
            </button>
        </div>
    </div>
    @if($allowMedia)
        <div class="article-comment-form__preview" data-comment-preview @unless($stickerValue) hidden @endunless>
            <span data-comment-preview-label>{{ $stickerValue ? $stickers[$stickerValue][0] : '' }}</span>
            <button type="button" class="article-comment-icon" data-remove-attachment aria-label="{{ site_t('Gỡ tệp đính kèm') }}"
                    title="{{ site_t('Gỡ tệp đính kèm') }}" data-enhance-comment hidden><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </div>
    @endif
    <p class="article-comment-form__error" id="{{ $fieldId }}-error" role="alert" @unless($fieldError) hidden @endunless>{{ $fieldError }}</p>
</div>
