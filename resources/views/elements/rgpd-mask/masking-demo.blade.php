{{-- Repris de la démo du hero de rgpd-mask.fr : animée étape par étape par le script ci-dessous ; sans JS ou en mouvement réduit, la carte reste statique. --}}
@php
    $tools = ['make' => 'Make', 'n8n' => 'n8n', 'airtable' => 'Airtable', 'code' => 'Code'];
    $providers = ['openai' => 'OpenAI', 'anthropic' => 'Anthropic', 'mistral' => 'Mistral', 'gemini' => 'Gemini'];
    $piiClasses = 'border border-dashed border-transparent px-1 py-0.5 transition-colors duration-300 data-on:border-yellow data-on:text-yellow';
    $tagClasses = 'whitespace-nowrap bg-yellow px-1 py-0.5 text-blue-dark transition-opacity duration-300 data-hidden:opacity-0';
@endphp

<div data-masking-demo class="group/demo overflow-hidden border border-gray bg-blue-dark font-title text-sm">
    <div class="flex min-h-12 items-center justify-between gap-3 border-b border-gray px-5 py-2 text-xs uppercase">
        <p class="flex items-center gap-2.5">
            <span class="relative flex size-2" aria-hidden="true">
                <span class="absolute inline-flex size-full bg-yellow opacity-60 motion-safe:animate-ping"></span>
                <span class="relative inline-flex size-2 bg-yellow"></span>
            </span>
            RGPD Mask · en action
        </p>
        <p data-demo="step" class="text-gray"></p>
        <button type="button" data-demo="replay" hidden class="cursor-pointer uppercase text-gray hover:text-yellow">
            Rejouer
        </button>
    </div>

    <div class="flex flex-col gap-2 border-b border-gray px-5 py-4">
        <p class="text-xs uppercase text-gray">Ce que votre scénario envoie</p>
        <p class="flex gap-3">
            <span class="text-yellow" aria-hidden="true">›</span>
            <span data-demo="prompt" class="min-h-20 leading-6 wrap-break-word group-data-animated/demo:invisible">Rédige une relance pour <span data-demo="pii" data-on class="{{ $piiClasses }}">Claire Martin</span> (<span data-demo="pii" data-on class="{{ $piiClasses }}">claire.martin@exemple.fr</span>, <span data-demo="pii" data-on class="{{ $piiClasses }}">06 12 34 56 78</span>)&nbsp;: sa facture de 1&nbsp;240&nbsp;€ est impayée depuis le 3 septembre.</span>
        </p>
    </div>

    <div class="bg-blue bg-[radial-gradient(var(--color-gray)_1px,transparent_1px)] bg-size-[16px_16px] px-4 py-6 sm:px-5" aria-hidden="true">
        <div class="flex items-center">
            <div class="flex-none border border-gray bg-blue-dark p-2.5 sm:px-3">
                <div class="h-5 overflow-hidden">
                    <div data-demo="tool-roller" class="group-data-animated/demo:invisible">
                        @foreach (range(1, 3) as $copy)
                            @foreach ($tools as $file => $name)
                                <p class="flex h-5 items-center gap-1.5">
                                    @if ($file === 'code')
                                        <span class="w-4 flex-none text-center text-yellow">&lt;/&gt;</span>
                                    @else
                                        @include("elements.icon.brands.{$file}")
                                    @endif
                                    {{ $name }}
                                </p>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
            <span class="relative h-0 flex-1 border-t-2 border-dashed border-gray"><span data-demo="packet" class="absolute -top-[5px] left-0 size-2 bg-white opacity-0"></span></span>
            <div data-demo="mask" class="flex-none border border-yellow bg-blue-dark p-2.5 transition-shadow duration-300 data-on:ring-4 data-on:ring-yellow/30 sm:p-3">
                <img src="{{ asset('img/logos/rgpd-mask-symbol.svg') }}" alt="RGPD Mask" class="block h-5 w-auto" width="20" height="20">
            </div>
            <span class="relative h-0 flex-1 border-t-2 border-dashed border-yellow"><span data-demo="packet" class="absolute -top-[5px] left-0 size-2 bg-yellow opacity-0"></span></span>
            <div data-demo="target" class="flex-none border border-gray bg-blue-dark p-2.5 transition-colors duration-300 data-on:border-yellow sm:px-3">
                <div class="h-5 overflow-hidden">
                    <div data-demo="provider-roller" class="group-data-animated/demo:invisible">
                        @foreach (range(1, 3) as $copy)
                            @foreach ($providers as $file => $name)
                                <p class="flex h-5 items-center gap-1.5">@include("elements.icon.brands.{$file}"){{ $name }}</p>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-col gap-2 border-t border-gray px-5 py-4">
        <p class="text-xs uppercase text-gray">Ce que reçoit le fournisseur d’IA</p>
        <p class="flex gap-3">
            <span class="text-yellow" aria-hidden="true">›</span>
            <span data-demo="output" class="min-h-20 leading-6 wrap-break-word transition-opacity duration-500 group-data-animated/demo:invisible data-hidden:opacity-0">Rédige une relance pour <span data-demo="tag" class="{{ $tagClasses }}">[NAME_1]</span> (<span data-demo="tag" class="{{ $tagClasses }}">[EMAIL_1]</span>, <span data-demo="tag" class="{{ $tagClasses }}">[PHONE_1]</span>)&nbsp;: sa facture de 1&nbsp;240&nbsp;€ est impayée depuis le 3 septembre.</span>
        </p>
    </div>
</div>

<script>
    (() => {
        const demo = document.currentScript.previousElementSibling;

        if (matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        demo.toggleAttribute('data-animated', true);

        const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));
        const one = (name) => demo.querySelector(`[data-demo="${name}"]`);
        const all = (name) => [...demo.querySelectorAll(`[data-demo="${name}"]`)];
        const set = (elements, attribute, on) => [elements].flat().forEach((element) => element.toggleAttribute(attribute, on));

        const [step, replay, prompt, toolRoller, providerRoller, mask, target, output] = ['step', 'replay', 'prompt', 'tool-roller', 'provider-roller', 'mask', 'target', 'output'].map(one);
        const [pii, packets, tags] = ['pii', 'packet', 'tag'].map(all);
        const rollers = [toolRoller, providerRoller];

        // Each roller holds three copies of its list (rows of 1.25rem, cf. h-5): it scrolls one full list, then stops on a random row.
        const roll = (roller) => {
            const count = roller.children.length / 3;
            const index = Math.floor(Math.random() * count);

            return roller.animate([{ transform: 'translateY(1.25rem)' }, { transform: `translateY(-${(count + index) * 1.25}rem)` }], {
                duration: 1200,
                easing: 'cubic-bezier(0.16, 1, 0.3, 1)',
                fill: 'forwards',
            }).finished;
        };

        const walker = document.createTreeWalker(prompt, NodeFilter.SHOW_TEXT);
        const texts = [];

        while (walker.nextNode()) {
            texts.push([walker.currentNode, walker.currentNode.textContent]);
        }

        const travel = (packet) => packet.animate([{ left: '0', opacity: 1 }, { left: 'calc(100% - 0.5rem)', opacity: 1 }], { duration: 800, easing: 'ease-in-out' }).finished;

        const reset = () => {
            texts.forEach(([node]) => (node.textContent = ''));
            rollers.forEach((roller) => {
                roller.getAnimations().forEach((animation) => animation.cancel());
                roller.style.transform = 'translateY(1.25rem)';
            });
            set(pii, 'data-on', false);
            set([output, ...tags], 'data-hidden', true);
        };

        reset();
        demo.removeAttribute('data-animated');

        const run = async () => {
            reset();

            step.textContent = '1 · Rédaction';
            roll(toolRoller);

            for (const [node, text] of texts) {
                for (let i = 1; i <= text.length; i++) {
                    node.textContent = text.slice(0, i);
                    await wait(22);
                }
            }

            await wait(400);

            step.textContent = '2 · Fournisseur';
            await roll(providerRoller);
            await wait(600);

            step.textContent = '3 · Masquage';
            await travel(packets[0]);
            set([mask, ...pii], 'data-on', true);
            await wait(1200);
            set(mask, 'data-on', false);

            step.textContent = '4 · Envoi';
            await travel(packets[1]);
            set(target, 'data-on', true);
            set(output, 'data-hidden', false);

            for (const tag of tags) {
                await wait(250);
                set(tag, 'data-hidden', false);
            }

            await wait(1500);
            set(target, 'data-on', false);
            step.textContent = '';
            replay.hidden = false;
        };

        replay.addEventListener('click', () => {
            replay.hidden = true;
            run();
        });

        wait(600).then(run);
    })();
</script>
