<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class ParticipantLayout extends Component
{
    public function render(): View
    {
        return view('layouts.participant');
    }
}
