<?php

namespace App\Livewire;

use Livewire\Component;

class Faqs extends Component
{
    public $openFaq = null;
    public $faqs;

    public function mount($faqs = [])
    {
        $this->faqs = [
            [
                'id' => 1,
                'question' => 'What is a fungal skin disease?',
                'answer' => 'A fungal skin disease is an infection caused by fungi that affects the skin, hair, or nails. Common examples include athlete\'s foot, ringworm, and yeast infections.',
            ],
            [
                'id' => 2,
                'question' => 'How do I know if I have a fungal skin disease?',
                'answer' => 'Symptoms of fungal skin diseases can include redness, itching, scaling, and sometimes blistering or oozing. If you suspect you have a fungal infection, it\'s best to consult a healthcare professional for an accurate diagnosis.',
            ],
            [
                'id' => 3,
                'question' => 'How are fungal skin diseases treated?',
                'answer' => 'Fungal skin diseases are typically treated with antifungal medications, which can be applied topically or taken orally, depending on the severity of the infection. It\'s important to follow the treatment plan prescribed by your healthcare provider.',
            ],
            [
                'id' => 4,
                'question' => 'Can fungal skin diseases be prevented?',
                'answer' => 'Yes, many fungal skin diseases can be prevented by maintaining good hygiene, keeping the skin dry and clean, avoiding sharing personal items like towels or shoes, and wearing breathable clothing.',
            ],
        ];
    }

    public function toggleFaq($faqId)
    {
        $this->openFaq = $this->openFaq === $faqId ? null : $faqId;
    }

    public function render()
    {
        return view('livewire.faqs', [
            'faqs' => $this->faqs,
            'openFaq' => $this->openFaq,
        ]);
    }
}