<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'slug' => 'de-solicode-a-mon-premier-emploi',
                'title' => 'De Solicode à mon premier emploi de développeur',
                'excerpt' => 'Comment la formation par projets à Solicode Tanger m\'a préparé à mon premier poste de développeur web.',
                'content' => "Quand je suis arrivé à Solicode, je ne connaissais que les bases du HTML et du CSS. Deux ans plus tard, je signais mon premier contrat de développeur.\n\nCe qui a fait la différence : travailler sur des projets réels, en équipe, avec des sprints et des revues comme en entreprise. Mon conseil aux apprenants : publiez votre code, demandez des retours, et ne restez jamais bloqué seul plus d'une journée.",
                'author_name' => 'Sara Benjelloun',
                'reading_time' => 4,
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'slug' => 'reussir-son-stage-de-fin-de-formation',
                'title' => 'Réussir son stage de fin de formation',
                'excerpt' => 'Les erreurs que j\'ai faites pendant mon stage, et ce que je ferais différemment aujourd\'hui.',
                'content' => "Mon stage de fin de formation a duré deux mois dans une agence web à Tanger. Au début, je n'osais poser aucune question.\n\nJ'ai compris ensuite qu'un stagiaire qui pose des questions précises progresse deux fois plus vite. Préparez vos questions, notez les réponses, et montrez votre avancement chaque jour, même petit.",
                'author_name' => 'Youssef Alami',
                'reading_time' => 3,
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'slug' => 'laravel-ce-que-j-aurais-aime-savoir',
                'title' => 'Laravel : ce que j\'aurais aimé savoir au début',
                'excerpt' => 'Migrations, Eloquent, Blade : les trois notions qui changent tout quand on débute avec Laravel.',
                'content' => "Au début, je créais mes tables à la main dans phpMyAdmin. Le jour où j'ai compris les migrations, mon travail en équipe est devenu simple.\n\nEnsuite Eloquent : un modèle, un scope, et les requêtes deviennent lisibles. Enfin Blade pour des vues propres et réutilisables. Maîtrisez ces trois notions avant tout le reste.",
                'author_name' => 'Karim Mansouri',
                'reading_time' => 5,
                'is_published' => true,
                'published_at' => now()->subDays(9),
            ],
            [
                'slug' => 'preparer-son-portfolio-github',
                'title' => 'Préparer un portfolio GitHub qui attire les recruteurs',
                'excerpt' => 'Un README clair, des projets terminés et des commits réguliers : ce que regardent vraiment les recruteurs.',
                'content' => "Un recruteur passe moins d'une minute sur votre profil GitHub. Il cherche trois choses : qui vous êtes, ce que vous savez faire, et des projets terminés.\n\nSoignez vos README avec des captures et des instructions d'installation, épinglez vos meilleurs projets, et commitez régulièrement. La régularité prouve le sérieux.",
                'author_name' => 'Sara Benjelloun',
                'reading_time' => 4,
                'is_published' => true,
                'published_at' => now()->subDays(14),
            ],
            [
                'slug' => 'travailler-en-equipe-avec-git',
                'title' => 'Travailler en équipe avec Git sans tout casser',
                'excerpt' => 'Branches, pull requests et messages de commit clairs : les habitudes qui évitent les conflits.',
                'content' => "Notre premier projet d'équipe a failli échouer à cause de conflits Git quotidiens. La solution n'était pas technique, elle était organisationnelle.\n\nUne branche par tâche, des commits petits et fréquents, un message qui explique le pourquoi, et une pull request relue par un collègue. Depuis, les conflits sont devenus rares.",
                'author_name' => 'Youssef Alami',
                'reading_time' => 3,
                'is_published' => true,
                'published_at' => now()->subDays(21),
            ],
            [
                'slug' => 'brouillon-mon-parcours-en-cours',
                'title' => 'Mon parcours (en cours de rédaction)',
                'excerpt' => 'Article en préparation, pas encore publié.',
                'content' => 'Contenu en cours de rédaction.',
                'author_name' => 'Karim Mansouri',
                'reading_time' => 1,
                'is_published' => false,
                'published_at' => null,
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}
