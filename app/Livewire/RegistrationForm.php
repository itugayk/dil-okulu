<?php

namespace App\Livewire;

use App\Models\Application;
use App\Models\Package;
use App\Models\Program;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Validate;
use Livewire\Component;

class RegistrationForm extends Component
{
    #[Validate('required|string|min:2|max:255')]
    public string $name = '';

    #[Validate('required|email|max:255')]
    public string $email = '';

    #[Validate('required|string|max:30')]
    public string $phone = '';

    #[Validate('required|string')]
    public string $language = '';

    #[Validate('nullable|exists:programs,id')]
    public $program_id = null;

    #[Validate('nullable|exists:packages,id')]
    public $package_id = null;

    #[Validate('required|string')]
    public string $preferred_mode = 'Online';

    #[Validate('nullable|string|max:2000')]
    public string $message = '';

    public bool $submitted = false;

    public function mount(?string $language = null, $package = null): void
    {
        if ($language) {
            $this->language = $language;
        }
        if ($package) {
            $this->package_id = $package;
        }
    }

    public function getProgramsProperty()
    {
        $query = Program::active()->orderBy('sort_order');

        if ($this->language) {
            $query->where('language', $this->language);
        }

        return $query->get();
    }

    public function getPackagesProperty()
    {
        return Package::active()->orderBy('sort_order')->get();
    }

    public function updatedLanguage(): void
    {
        $this->program_id = null;
    }

    public function submit(): void
    {
        $data = $this->validate();

        $application = Application::create(array_merge($data, [
            'source' => 'registration',
            'status' => 'yeni',
        ]));

        try {
            Mail::to($this->email)->send(new \App\Mail\ApplicationReceived($application));
        } catch (\Throwable $e) {
            // log sürücüsünde sessizce devam et
        }

        $this->submitted = true;
        $this->reset(['name', 'email', 'phone', 'message']);
    }

    public function render()
    {
        return view('livewire.registration-form');
    }
}
