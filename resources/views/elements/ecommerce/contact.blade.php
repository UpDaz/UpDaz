<section class="relative">
    <div class="container mx-auto">
      <div class="grid items-start justify-start gap-8 md:grid-cols-2 md:gap-16">
        <div class="flex flex-col gap-4 md:gap-8">
          <div class="flex flex-col items-start md:flex-row md:items-center justify-start gap-8">
              <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                  @include('elements.icon.discussion-question')
              </div>
              <h2>Vous avez un projet ou souhaitez en savoir plus&nbsp;?</h2>
          </div>
          <p>Envoyez-moi un message grâce à ce formulaire et je vous répondrai dans les plus brefs délais.</p>
        </div>
        <div>
          <x-contact-form />
        </div>
      </div>
    </div>
  </section>
