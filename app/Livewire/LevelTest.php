<?php

namespace App\Livewire;

use App\Models\Application;
use App\Models\Package;
use App\Models\TestQuestion;
use App\Support\LevelResult;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Validate;
use Livewire\Component;

class LevelTest extends Component
{
    public string $step = 'intro'; // intro | quiz | result

    public string $language = 'İngilizce';

    #[Validate('required|string|min:2|max:255')]
    public string $name = '';

    #[Validate('required|email|max:255')]
    public string $email = '';

    public int $current = 0;

    /** @var array<int,int> question_id => chosen option index */
    public array $answers = [];

    public ?array $result = null;

    public ?Package $recommendedPackage = null;

    public bool $saved = false;

    public function getQuestionsProperty()
    {
        return TestQuestion::active()
            ->where('language', $this->language)
            ->orderBy('sort_order')
            ->get();
    }

    public function start(): void
    {
        $this->validate();

        if ($this->questions->isEmpty()) {
            $this->addError('name', 'Bu dil için henüz test sorusu eklenmemiş.');

            return;
        }

        $this->step = 'quiz';
        $this->current = 0;
        $this->answers = [];
    }

    public function choose(int $questionId, int $optionIndex): void
    {
        $this->answers[$questionId] = $optionIndex;
    }

    public function next(): void
    {
        if ($this->current < $this->questions->count() - 1) {
            $this->current++;
        }
    }

    public function prev(): void
    {
        if ($this->current > 0) {
            $this->current--;
        }
    }

    public function finish(): void
    {
        $questions = $this->questions;
        $total = $questions->count();

        $correct = $questions->reduce(function ($carry, $q) {
            return $carry + ((($this->answers[$q->id] ?? -1) === (int) $q->correct_index) ? 1 : 0);
        }, 0);

        $this->result = LevelResult::fromScore($correct, $total);

        $this->recommendedPackage = Package::active()
            ->where('type', $this->result['package_type'])
            ->orderBy('sort_order')
            ->first()
            ?? Package::active()->orderBy('sort_order')->first();

        // Adayı kaydet + sonuç e-postası gönder
        $application = Application::create([
            'name' => $this->name,
            'email' => $this->email,
            'language' => $this->language,
            'package_id' => $this->recommendedPackage?->id,
            'level' => $this->result['code'],
            'test_score' => $correct,
            'source' => 'level_test',
            'status' => 'yeni',
            'message' => "Seviye testi sonucu: {$this->result['code']} ({$correct}/{$total} doğru).",
        ]);

        try {
            Mail::to($this->email)->send(new \App\Mail\LevelTestResult($application, $this->result, $this->recommendedPackage));
        } catch (\Throwable $e) {
            // Mail log sürücüsünde sessizce devam et
        }

        $this->saved = true;
        $this->step = 'result';
    }

    public function restart(): void
    {
        $this->reset(['step', 'current', 'answers', 'result', 'recommendedPackage', 'saved']);
        $this->step = 'intro';
    }

    public function render()
    {
        return view('livewire.level-test');
    }
}
