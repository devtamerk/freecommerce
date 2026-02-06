<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;

class Toast extends Component
{
    public array $messages = [];

    #[On('toast')]
    public function push(string $message, string $type = 'success'): void
    {
        $this->messages[] = [
            'id' => (string) Str::uuid(),
            'message' => $message,
            'type' => $type,
            'time' => now()->timestamp,
        ];
    }

    public function prune(): void
    {
        $now = now()->timestamp;
        $this->messages = array_values(array_filter($this->messages, function ($message) use ($now) {
            return ($now - $message['time']) < 6;
        }));
    }

    public function render()
    {
        return view('livewire.admin.toast');
    }
}
