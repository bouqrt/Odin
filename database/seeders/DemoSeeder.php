<?php

namespace Database\Seeders;

use App\Models\category;
use App\Models\link;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        throw_unless(config('odin.demo') && DB::getDefaultConnection() === 'demo', 'Base démo requise');
        if (User::exists()) {
            throw_unless(User::count() === 1, 'Base démo non vide');

            return;
        }
        DB::transaction(function () {
            $user = User::create(['name' => 'Samira', 'email' => 'reader@example.invalid', 'password' => Str::random(50)]);
            $owner = ['user_id' => $user->id];
            $categories = collect(['Développement', 'Design', 'Données', 'Outils'])->map(fn ($name) => category::create($owner + compact('name')));
            $tags = collect(['référence', 'à lire', 'atelier', 'documentation'])->map(fn ($name) => Tag::create($owner + compact('name')));
            foreach ([
                ['PHP', 'www.php.net', 0], ['Figma', 'www.figma.com', 1], ['PostgreSQL', 'www.postgresql.org', 2],
                ['Git', 'git-scm.com', 3], ['Vue.js', 'vuejs.org', 0], ['Google Fonts', 'fonts.google.com', 1],
                ['SQLite', 'www.sqlite.org', 2], ['Docker', 'www.docker.com', 3], ['Laravel', 'laravel.com', 0],
                ['Material Design', 'm3.material.io', 1], ['Open Data France', 'www.data.gouv.fr', 2],
                ['VS Code', 'code.visualstudio.com', 3], ['React', 'react.dev', 0], ['Lucide', 'lucide.dev', 1],
                ['OpenStreetMap', 'www.openstreetmap.org', 2], ['MDN Web Docs', 'developer.mozilla.org', 0],
            ] as $i => [$title,$host,$index]) {
                $item = link::create($owner + ['title' => $title, 'url' => 'https://'.$host.'/', 'category_id' => $categories[$index]->id, 'favorite' => $i % 3 === 0]);
                $item->tags()->attach($tags[($i + 1) % 4]);
            }
        });
    }
}
