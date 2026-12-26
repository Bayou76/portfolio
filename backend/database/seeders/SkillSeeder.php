<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            ['name' => 'HTML / CSS',     'category' => 'frontend',      'level' => 90, 'order' => 1],
            ['name' => 'JavaScript',     'category' => 'frontend',      'level' => 85, 'order' => 2],
            ['name' => 'React',          'category' => 'frontend',      'level' => 85, 'order' => 3],
            ['name' => 'Redux',          'category' => 'frontend',      'level' => 75, 'order' => 4],
            ['name' => 'API REST',       'category' => 'frontend',      'level' => 80, 'order' => 5],
            ['name' => 'PHP',            'category' => 'backend',       'level' => 70, 'order' => 6],
            ['name' => 'MySQL',          'category' => 'backend',       'level' => 70, 'order' => 7],
            ['name' => 'Git / GitHub',   'category' => 'outils_devops', 'level' => 80, 'order' => 8],
            ['name' => 'Docker',         'category' => 'outils_devops', 'level' => 60, 'order' => 9],
            ['name' => 'Figma',          'category' => 'outils_devops', 'level' => 75, 'order' => 10],
            ['name' => 'VS Code',        'category' => 'outils_devops', 'level' => 90, 'order' => 11],
            ['name' => 'IntelliJ IDEA',  'category' => 'outils_devops', 'level' => 55, 'order' => 12],
            ['name' => 'Python',         'category' => 'langages',      'level' => 15, 'order' => 13],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name']],
                [
                    'category' => $skill['category'],
                    'level'    => $skill['level'],
                    'order'    => $skill['order'],
                ]
            );
        }
    }
}
