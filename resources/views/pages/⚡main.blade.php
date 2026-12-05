<?php

use Livewire\Attributes\Layout;
use Livewire\Component;

new class extends Component
{
    #[Layout('layouts.main')]
    public function render()
    {
        return view('pages.⚡main');
    }
};
?>

<div>
    <h1>Главная</h1>
    <p>Добро пожаловать в Cyber Club</p>
</div>