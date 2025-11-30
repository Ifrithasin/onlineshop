<?php

namespace App\Http\Livewire;

use App\Models\Product;
use Livewire\Component;

class HomepageComponent extends Component
{
    public function render()
    {
        return view('livewire.homepage-component',['products'=>Product::all()]);
    }
}
