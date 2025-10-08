<?php

namespace App\Livewire;

use Livewire\Component;

class ContactUs extends Component
{
    public $first_name = '';
    public $last_name = '';
    public $email = '';
    public $phone_number = '';
    public $subject = 'General Inquiries';
    public $message = '';

    protected $rules = [
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone_number' => 'required|string|max:20',
        'subject' => 'required|string',
        'message' => 'required|string|min:10',
    ];

    protected $messages = [
        'first_name.required' => 'First name is required.',
        'last_name.required' => 'Last name is required.',
        'email.required' => 'Email address is required.',
        'email.email' => 'Please enter a valid email address.',
        'phone_number.required' => 'Phone number is required.',
        'message.required' => 'Message is required.',
        'message.min' => 'Message must be at least 10 characters.',
    ];

    public function submit()
    {
        $this->validate();

        // Handle form submission logic here
        // For example: send email, save to database, etc.
        
        // Reset form after successful submission
        $this->reset();
        
        // You can add a success message or redirect
        session()->flash('success', 'Your message has been sent successfully!');
    }

    public function render()
    {
        return view('livewire.contact-us');
    }
}