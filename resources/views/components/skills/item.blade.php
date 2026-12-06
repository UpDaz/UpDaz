<div class="flex gap-2 @if ($icon) items-center @else items-baseline @endif">
    @if ($icon)
        @include("elements.icon.brands.{$icon}")
    @else
        <span aria-hidden="true">·</span>
    @endif
    @isset($text)
        @if ($href)
            <a href="{{ $href }}" class="underline">{{ $text }}</a>
        @else
            <span>{{ $text }}</span>
        @endif
    @endisset
</div>
