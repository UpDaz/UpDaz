@php
    $steps = [
        [
            'icon' => 'discussion-question',
            'title' => 'Cadrer',
            'text' => 'Nous définissons ensemble la demande, les objectifs, les contraintes et les règles métier. Si l’application existe déjà, j’analyse son code.',
        ],
        [
            'icon' => 'question-mark',
            'title' => 'Challenger',
            'text' => 'L’IA cherche les oublis, les contradictions et les cas limites. Les réponses viennent de vous et de moi.',
        ],
        [
            'icon' => 'calendar',
            'title' => 'Planifier',
            'text' => 'Le projet est découpé en tâches courtes et vérifiables. Rien ne démarre avant que j’aie validé le plan.',
        ],
        [
            'icon' => 'programming',
            'title' => 'Réaliser',
            'text' => 'Des agents IA spécialisés par rôle produisent le code, tâche par tâche, en suivant ce plan.',
        ],
        [
            'icon' => 'check-list',
            'title' => 'Vérifier',
            'text' => 'Chaque modification passe quatre contrôles : tests automatisés, qualité du code, audit de sécurité et revue par un second agent. Si l’un échoue, le code repart en correction.',
        ],
        [
            'icon' => 'users-check',
            'title' => 'Valider',
            'text' => 'Je relis le code et je décide s’il peut être livré.',
        ],
        [
            'icon' => 'book',
            'title' => 'Documenter',
            'text' => 'Les décisions et les règles du projet sont consignées. La prochaine évolution repart de ce contexte, pas de zéro.',
        ],
        [
            'icon' => 'window-cloud',
            'title' => 'Déployer et surveiller',
            'text' => 'Je déclenche la mise en production, puis je surveille l’application. En cas d’incident, l’IA m’aide à analyser les logs pour corriger plus vite.',
        ],
    ];
@endphp

<section id="etapes" class="pt-24 -mt-24">
    <div class="container flex flex-col gap-8 mx-auto md:gap-16">
        <h2 class="sm:text-center sm:text-4xl">Maitriser votre projet, <span class="text-yellow">étape par étape</span></h2>
        <ol class="grid grid-cols-1 gap-8 md:grid-cols-2 xl:grid-cols-3 md:gap-x-8 md:gap-y-16">
            @foreach ($steps as $step)
                <li>
                    <x-skills.box>
                        <x-slot:icon>
                            @include("elements.icon.{$step['icon']}")
                        </x-slot:icon>
                        <x-slot:title>
                            <h3>{{ $loop->iteration }}. {{ $step['title'] }}</h3>
                        </x-slot:title>
                        <p class="text-left">{{ $step['text'] }}</p>
                    </x-skills.box>
                </li>
            @endforeach
        </ol>
    </div>
</section>
