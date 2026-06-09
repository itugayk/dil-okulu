<?php

namespace Database\Seeders;

use App\Models\TestQuestion;
use Illuminate\Database\Seeder;

class TestQuestionSeeder extends Seeder
{
    public function run(): void
    {
        // İngilizce seviye testi — kolaydan zora (A1 → C1)
        $questions = [
            // A1
            ['level' => 'A1', 'question' => 'Hello! ___ name is Anna.', 'options' => ['My', 'I', 'Me', 'Mine'], 'correct_index' => 0],
            ['level' => 'A1', 'question' => 'She ___ a doctor.', 'options' => ['am', 'is', 'are', 'be'], 'correct_index' => 1],
            ['level' => 'A1', 'question' => 'There ___ three books on the table.', 'options' => ['is', 'am', 'are', 'be'], 'correct_index' => 2],

            // A2
            ['level' => 'A2', 'question' => 'I ___ to the cinema last weekend.', 'options' => ['go', 'going', 'went', 'goes'], 'correct_index' => 2],
            ['level' => 'A2', 'question' => 'There isn’t ___ milk in the fridge.', 'options' => ['some', 'many', 'any', 'a'], 'correct_index' => 2],
            ['level' => 'A2', 'question' => 'My brother is ___ than me.', 'options' => ['tall', 'taller', 'tallest', 'more tall'], 'correct_index' => 1],

            // B1
            ['level' => 'B1', 'question' => 'If it rains tomorrow, we ___ at home.', 'options' => ['stay', 'will stay', 'stayed', 'would stay'], 'correct_index' => 1],
            ['level' => 'B1', 'question' => 'I have lived here ___ 2015.', 'options' => ['since', 'for', 'from', 'during'], 'correct_index' => 0],
            ['level' => 'B1', 'question' => 'This is the best film I ___ ever seen.', 'options' => ['have', 'has', 'had', 'having'], 'correct_index' => 0],

            // B2
            ['level' => 'B2', 'question' => 'By the time we arrived, the show ___.', 'options' => ['already started', 'has already started', 'had already started', 'was already start'], 'correct_index' => 2],
            ['level' => 'B2', 'question' => 'I’d rather you ___ smoke in here.', 'options' => ['don’t', 'didn’t', 'won’t', 'haven’t'], 'correct_index' => 1],
            ['level' => 'B2', 'question' => 'The project must ___ by Friday.', 'options' => ['complete', 'be completed', 'completing', 'to complete'], 'correct_index' => 1],

            // C1
            ['level' => 'C1', 'question' => 'Not only ___ late, but he also forgot the documents.', 'options' => ['he was', 'was he', 'he is', 'is he'], 'correct_index' => 1],
            ['level' => 'C1', 'question' => 'Had I known about the meeting, I ___ attended.', 'options' => ['would have', 'will have', 'would', 'had'], 'correct_index' => 0],
            ['level' => 'C1', 'question' => 'Choose the most precise word: Her argument was utterly ___ and convinced everyone.', 'options' => ['cogent', 'cohesive', 'coherent', 'consistent'], 'correct_index' => 0],
        ];

        foreach ($questions as $i => $data) {
            TestQuestion::create(array_merge($data, [
                'language' => 'İngilizce',
                'points' => 1,
                'is_active' => true,
                'sort_order' => $i,
            ]));
        }
    }
}
