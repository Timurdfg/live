<?php

namespace App\Livewire\Country;

use App\Models\Country;
use Livewire\Attributes\Validate;
use Livewire\Component;

class AddCountry extends Component
{
        #[Validate()]
        public string $name = '';

        public function rules()
        {
            return [
                'name' => 'required|string|min:3|max:255'
            ];
        }

        public function addCountry()
    {
        $validated = $this->validate();

        Country::create($validated);

        $this->reset();

        session()->flash('ok', 'Country created successfully');

        $this->dispatch('addCountry');

    }
public function render()
    {
        return view('livewire.country.add-country');
    }
}
