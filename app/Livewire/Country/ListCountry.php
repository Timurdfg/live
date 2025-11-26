<?php

namespace App\Livewire\Country;

use App\Models\Country;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ListCountry extends Component
{
    use WithPagination;

    public string $limit = '10';

    public array $limits = [10,25,50,100];

    public string $search = '';

    public string $sort = 'ID';

    public string $direction = 'desc';

    public array $sorts = ['ID','Name'];

    public function changeSort($sort)
    {
        if( $this->sort == $sort)
        {
            $this->direction = $this->direction === 'asc' ? 'desc' : 'asc';
            return;
        }
        $this->sort = $sort;

    }

    public function paginate()
    {
        $this->resetPage();
    }

    public function deleteCategory(Country $country)
    {
        $country->delete();

        session()->flash('ok', 'Country deleted successfully');
    }
    #[On('addCountry')]
    public function render()
    {
        $countries = Country::where('name', 'like', '%'.$this->search.'%')
        ->orderBy($this->sort, $this->direction)
        ->paginate($this->limit);

        return view('livewire.country.list-country', [
        'countries' => $countries
        ]);
    }
}
