<div>
    <section class="text-gray-600 body-font">
        <div class="container px-5 mx-auto">
            <div class="flex flex-col text-center w-full">
                <h1 class="sm:text-3xl text-2xl font-medium title-font mb-4 text-gray-900">List Country</h1>
            </div>
            <div class="flex justify-between w-full ">
                <select wire:change='paginate' wire:model='limit' class="border border-gray-300 p-2">
                    @foreach ($limits as $key => $item)
                        <option wire:key='{{ $key }}' value="{{ $item }}">{{ $item }}</option>
                    @endforeach
                </select>
                <input wire:model.live.debounce.300ms='search' type="text" placeholder="Search..." class="border border-gray-300 p-2">
            </div>
            <table class="w-full mt-4">
                <thead>
                    <tr class="grid grid-cols-[50px_100px_1fr_100px] text-left bg-gray-200 px-2 py-3">
                        <th wire:click='changeSort("ID")' class="cursor-pointer">
                            <x-sort_country field='ID' :sort="$sort" :direction='$direction' />
                        </th>
                        <th>Flag</th>
                        <th wire:click='changeSort("Name")' class="cursor-pointer">
                            <x-sort_country field='Name' :sort="$sort" :direction='$direction' />
                        </th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($countries as $country)
                        <tr wire:key='{{ $country->id }}'
                            class="grid grid-cols-[50px_100px_1fr_100px] text-left bg-gray-200 p-2 odd:bg-white even:bg-gray-200 hover:bg-gray-500 hover:text-white items-center">
                            <td class="flex items-center justify-start">{{ $country->id }}</td>
                            <td>
                                <img alt="" 
                                     class="w-16 h-10 bg-gray-100 object-cover object-center" 
                                     src="{{ asset('storage/'.$country->flag) }}">
                            </td>
                            
                            <td class="pl-2">{{ $country->name }}</td>
                            <td>
                                <button wire:click='deleteCountry({{ $country->id }})'
                                    class="text-white bg-red-500 border-0 py-1 px-4 focus:outline-none hover:bg-red-600 rounded text-sm">Delete</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="py-2">
                {{ $countries->links() }}
            </div>
        </div>
    </section>
</div>