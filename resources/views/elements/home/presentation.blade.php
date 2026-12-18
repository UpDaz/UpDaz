<section id="presentation" class="-mt-24 pt-24">
    <div class="container mx-auto flex flex-col">
        <div class="mt-12 flex flex-col items-center gap-12 lg:flex-row lg:items-start md:gap-16">
            <div class="lg:w-100 top-24 inline-flex items-center justify-center rounded-full lg:sticky flex-col gap-12">
                <div class="relative overflow-hidden rounded-md border-2 border-dark">
                    @include('elements.html.webp-image', [
                        'source' => asset('img/profile.jpg'),
                        'alt' => 'Photo de profil de Matthieu DAZORD, développeur web freelance à Bordeaux',
                        'width' => '253',
                        'height' => '253',
                        'class' => 'object-cover object-center',
                        'title' => 'Matthieu DAZORD',
                    ])
                </div>
                <ul class="flex w-full flex-wrap items-center justify-center gap-8 sm:justify-start md:w-auto md:gap-4" aria-label="Profils de Matthieu DAZORD">
                    <li>
                        <a href="https://fr.linkedin.com/in/matthieu-dazord" target="_blank" rel="me noopener" class="btn btn-secondary btn-sm" title="Profil LinkedIn de Matthieu DAZORD">
                            <img src="{{ asset('img/logos/white/linkedin.svg') }}" width="24" height="24" alt="" loading="lazy">
                        </a>
                    </li>
                    <li>
                        <a href="https://github.com/UpDaz" target="_blank" rel="me noopener" class="btn btn-secondary btn-sm" title="Profil GitHub de Matthieu DAZORD">
                            <img src="{{ asset('img/logos/white/github.svg') }}" width="24" height="24" alt="" loading="lazy">
                        </a>
                    </li>
                    <li>
                        <a href="https://www.malt.fr/profile/matthieudazord" target="_blank" rel="me noopener" class="btn btn-secondary btn-sm" title="Profil Malt de Matthieu DAZORD">
                            <img src="{{ asset('img/logos/white/malt.svg') }}" width="24" height="24" alt="" loading="lazy">
                        </a>
                    </li>
                </ul>
            </div>
            <div class="sm:mt-0 sm:pb-8 sm:pl-8 sm:text-left md:pb-16 lg:pl-16">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-center gap-8 lg:justify-start">
                    <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12 *:rotate-45">
                        @include('elements.icon.hand-check')
                    </div>
                    <p class="font-title text-3xl font-bold">Vous avez frappé à la bonne porte</p>
                </div>
                <div class="text-md my-4 leading-relaxed">
                    Je suis <b class="text-yellow">Matthieu</b>, développeur full-stack à Bordeaux depuis {{ now()->year - 2014 }} ans.<br /><br />
                    Après plusieurs années en agence de communication et dans des entreprises spécialisées, j'ai acquis
                    des
                    <a href="#competences" @click.prevent="scrollToTarget('#competences')" class="btn btn-white btn-xs">compétences techniques</a> et <b>une expertise</b> dans la réalisation et la maintenance d'applications web.
                    <br /><br />
                    Vous travaillez <b>directement avec moi</b>&nbsp;: la personne qui écoute votre besoin est celle qui écrit, relit et maintient le code. L’IA m’apporte un second regard exigeant&nbsp;; la décision et la responsabilité restent les miennes.
                    <br /><br />
                    <div class="flex w-full flex-col justify-between gap-8">
                        <div class="grid grid-cols-2 gap-4 lg:grid-cols-3">
                            <x-button.secondary href="#competences" @click.prevent="scrollToTarget('#competences')" title="Ce que propose updaz">
                                Compétences
                            </x-button.secondary>
                            <x-button.secondary href="#references" @click.prevent="scrollToTarget('#references')" title="Références Updaz">
                                Références
                            </x-button.secondary>
                            <x-button.primary href="#contact" classes="col-span-2 md:col-span-1" title="Vous avez des questions ?" @click.prevent="scrollToTarget('#contact')">
                                J'ai un projet
                            </x-button.primary>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script type="text/javascript">
    document.addEventListener('alpine:init', () => {
        Alpine.data('presentation', () => ({
            scrollToTarget: function(target) {
                window.scrollTo({
                    top: document.querySelector(target).offsetTop,
                    left: 0
                });
            }
        }))
    })
</script>
