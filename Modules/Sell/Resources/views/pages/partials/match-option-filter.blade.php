<details class="club-matches-picker">
    <summary>
        <span class="club-matches-picker__label">{{ $pickerLabel }}</span>
        <span class="club-matches-picker__value">{{ $pickerValue }}</span>
        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
    </summary>
    <ul aria-label="{{ $pickerLabel }}">
        @foreach($pickerOptions as $option)
            <li>
                <a href="{{ $option['url'] }}" @if($option['selected']) aria-current="true" @endif>
                    {{ $option['label'] }}
                    @if($option['selected'])
                        <i class="fa-solid fa-check" aria-hidden="true"></i>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>
</details>
