<?php

namespace App\Livewire;

use App\Models\Devotion;
use Livewire\Component;

class DevotionsList extends Component
{
    public function render()
    {
        return view('livewire.devotions-list', [
            'devotions' => Devotion::where('is_published', true)->latest('devotion_date')->get()
        ]);
    }
}