<section id="opquast" class="pt-24 -mt-24">
    <div class="container mx-auto">
        <div class="flex flex-col-reverse gap-16 sm:gap-0 sm:flex-row ">
            <div
                class="flex flex-col items-start justify-start gap-8 border-gray sm:w-3/4 sm:pr-8 sm:py-8 md:pr-16 md:py-16 sm:border-r sm:border-t-0 sm:text-left">
                <div class="flex flex-col items-start md:flex-row md:items-center gap-8">
                    <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                        @include('elements.icon.check-list')
                    </div>
                    <h2>
                        Pourquoi choisir Webflow&nbsp;?
                    </h2>
                </div>
                <p class="leading-relaxed text-md">
                    Webflow vous permet de <b>mettre à jour votre site vous-même</b>, sans compétences techniques, une
                    fois qu’il est conçu et mis en ligne. Son interface visuelle permet de concevoir des designs sur
                    mesure, tout en profitant de performances dignes des meilleurs CMS. Le site se connecte à Make, n8n
                    ou Zapier pour automatiser le traitement de vos formulaires, y compris avec un traitement IA des
                    demandes, protégé par <a href="{{ route('rgpdMask') }}" class="btn btn-white btn-xs">RGPD Mask</a>.
                </p>
                <div class="flex flex-col items-start md:flex-row md:items-center gap-8">
                    <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                        @include('elements.icon.www')
                    </div>
                    <h2>
                        Utiliser Webflow pour quels types de sites&nbsp;?
                    </h2>
                </div>
                <p class="leading-relaxed text-md">
                    Webflow s’adapte à vos besoins&nbsp;:<br/>
                    <ul>
                        <li><b>Landing page / Site vitrine</b> → Idéal pour présenter un service ou un produit</li>
                        <li><b>Site CMS</b> → Gérez vos contenus dynamiquement (articles, actualités…)</li>
                        <li><b>E-commerce</b> → Pour un budget inférieur à 5&nbsp;000&nbsp;€&nbsp;HT, avec des concessions&nbsp;: petit catalogue, sans logique métier. Au-delà, voir la <a href="{{ route('ecommerce') }}" class="btn btn-white btn-xs">création de site e-commerce sur mesure</a>.</li>
                    </ul>
                </p>
            </div>
            <div class="max-w-full sm:pl-8 lg:px-12 md:w-1/4 sm:pt-8 md:pt-16">
                <div class="sticky sm:top-24">
                    <div class="relative mx-8 md:mx-0 overflow-hidden rounded-md">
                        <img src="{{ asset('img/logos/webflow.svg') }}" class="w-full bg-white" alt="Logo Webflow"
                            width="64" height="64">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
