<?php

namespace App\Livewire;

use App\Models\User;
use Attribute;
use Livewire\Component;

class Registration extends Component
{
    public $fullname = "";
    public $email_address = "";
    public $password = "";

    public function registerUser()
    {
        $User = User::create(attributes: [
            'fullname' => $this->fullname,
            'email_address' => $this->email_address,
            'password' => $this->password,
        ]);

        dd($User);
    }

    public function render()
    {
        return view('livewire.registration');
    }
}
