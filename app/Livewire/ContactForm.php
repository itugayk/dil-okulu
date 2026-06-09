<?php

namespace App\Livewire;

use App\Models\Application;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ContactForm extends Component
{
    #[Validate('required|string|min:2|max:255')]
    public string $name = '';

    #[Validate('required|email|max:255')]
    public string $email = '';

    #[Validate('nullable|string|max:30')]
    public string $phone = '';

    #[Validate('required|string|min:5|max:2000')]
    public string $message = '';

    public bool $submitted = false;

    public function submit(): void
    {
        $data = $this->validate();

        Application::create(array_merge($data, [
            'source' => 'contact',
            'status' => 'yeni',
        ]));

        $this->submitted = true;
        $this->reset(['name', 'email', 'phone', 'message']);
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
