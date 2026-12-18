<div x-data="menu" x-init="manageMenuDisplay();" class="ease-out-expo sticky top-0 z-50 w-full transition-[translate] duration-300 motion-reduce:transition-none" :class="displayMenu ? '' : '-translate-y-[calc(100%-2.5rem)]'" @scroll.window="manageMenuDisplay();" x-cloak>
    <nav id="menu" class="ease-out-expo mx-2 py-4 transition-[background-color] duration-300 motion-reduce:transition-none md:mx-4 md:py-6" :class="displayMenu ? (windowScrollY > 0 ? 'bg-blue-dark border-b border-dark' : 'bg-blue') : ''" x-cloak>
        <div class="container mx-auto">
            <div class="flex flex-wrap items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center" title="UpDaz">
                    <img src="{{ asset('img/logo.svg') }}" class="h-8 w-auto" width="100" height="32" alt="UpDaz Logo" title="UpDaz" />
                </a>
                @include('elements.menu-mobile')
                @include('elements.menu-desktop')
            </div>
        </div>
    </nav>
    <a href="https://www.rgpd-mask.fr/" target="_blank" rel="noopener" class="bg-blue-dark mx-2 flex h-10 items-center justify-center gap-2 border-white/10 px-4 text-xs font-medium text-white hover:underline md:mx-4 md:text-sm" :class="displayMenu ? (windowScrollY > 0 ? 'shadow-md' : '') : ''" x-cloak>
        <span class="text-yellow font-semibold">Nouveau&nbsp;:</span> <span class="hidden md:inline-block">protégez vos données personnelles avec</span> RGPD Mask <span class="btn btn-white btn-xs text-dark">@include('elements.icon.arrow-right')</span>
        <span class="sr-only">(nouvel onglet)</span>
    </a>
</div>

<script type="text/javascript">
    document.addEventListener('alpine:init', () => {
        Alpine.data('menu', () => ({
            openMobileMenu: false,
            displayMenu: true,
            windowScrollY: 0,
            oldScroll: 0,
            homeLink: '{{ route('home') }}',
            toggleMobileMenu: function() {
                if (this.openMobileMenu) {
                    this.closeMobileMenu();

                    return;
                }

                this.openMobileMenu = true;
                this.$nextTick(() => this.$refs.mobileMenuCloseButton.focus());
            },
            closeMobileMenu: function() {
                this.openMobileMenu = false;
                this.$nextTick(() => this.$refs.mobileMenuOpenButton.focus());
            },
            trapMobileMenuFocus: function(event) {
                const focusableElements = [...document.querySelectorAll('#mobile-menu a[href], #mobile-menu button')];
                const firstElement = focusableElements[0];
                const lastElement = focusableElements[focusableElements.length - 1];

                if (event.shiftKey && document.activeElement === firstElement) {
                    event.preventDefault();
                    lastElement.focus();

                    return;
                }

                if (!event.shiftKey && document.activeElement === lastElement) {
                    event.preventDefault();
                    firstElement.focus();
                }
            },
            scrollToTarget: function(target) {
                if (document.querySelector(target)) {
                    window.scrollTo({
                        top: document.querySelector(target).offsetTop,
                        left: 0
                    });
                    this.openMobileMenu = false;
                } else {
                    document.location.href = this.homeLink + target;
                }
            },
            manageMenuDisplay: function() {
                this.windowScrollY = window.scrollY;

                if (this.windowScrollY <= 0) {
                    this.displayMenu = true;
                    this.oldScroll = this.windowScrollY;

                    return;
                }

                if (Math.abs(this.windowScrollY - this.oldScroll) < 10) {
                    return;
                }

                this.displayMenu = this.oldScroll > this.windowScrollY;
                this.oldScroll = this.windowScrollY;
            }
        }))
    });
</script>
