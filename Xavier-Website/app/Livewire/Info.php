<?php

namespace App\Livewire;

use Livewire\Component;

class Info extends Component
{
    public array $cards = [
        [
            'title' => 'We Ask Questions',
            'desc' => 'To give proper guess, we need to know more about your symptoms.',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>'
        ],
        [
            'title' => 'We analyze your infection',
            'desc' => 'We use advanced AI technology to analyze visually your infection and provide accurate results.',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>'
        ],
        [
            'title' => 'We give a detailed information',
            'desc' => 'To help them in informed decision-making, we provide detailed information about the identified fungal skin disease.',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>'
        ],
    ];

    public function render()
    {
        return view('livewire.info');
    }
}
