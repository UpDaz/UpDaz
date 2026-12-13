<nav aria-label="Fil d'Ariane" class="hidden md:flex flex-wrap items-center justify-center gap-2">
    <a href="{{ route('home') }}" aria-label="Accueil" class="btn btn-secondary btn-xs *:size-4">
        @include('elements.icon.home')
    </a>
    @foreach ($links as $label => $link)
        <span aria-hidden="true" class="hidden md:inline-block">@include('elements.icon.arrow-right')</span>
        <a href="{{ $link }}" class="btn btn-white btn-xs" @if ($link === url()->current()) aria-current="page" @endif>{!! $label !!}</a>
    @endforeach
</nav>
