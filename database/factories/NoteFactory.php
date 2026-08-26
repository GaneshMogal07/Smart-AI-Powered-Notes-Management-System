<?php

namespace Database\Factories;

use App\Models\Note;
use Illuminate\Database\Eloquent\Factories\Factory;

class NoteFactory extends Factory
{
    protected $model = Note::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'content' => $this->faker->paragraph(3),
            'category' => $this->faker->randomElement(['DevOps', 'Backend', 'AI & ML', 'Architecture', 'Productivity']),
            'tags' => [$this->faker->word(), $this->faker->word()],
            'is_pinned' => $this->faker->boolean(20),
            'color' => '#ffffff',
        ];
    }
}
