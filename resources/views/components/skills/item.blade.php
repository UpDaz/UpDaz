<div class="flex gap-2 @if ($icon) items-center @else items-baseline @endif">
    @if ($icon)
        @include("elements.icon.brands.{$icon}", ['class' => 'size-5'])
    @elseif(!isset($href))
        <span aria-hidden="true">·</span>
    @endif
    @isset($text)
        @if ($href)
            <a href="{{ $href }}" class="btn btn-white btn-sm sm:btn-xs">{{ $text }}</a>
        @else
            <span>{{ $text }}</span>
        @endif
    @endisset
</div>
