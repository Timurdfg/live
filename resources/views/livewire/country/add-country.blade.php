<div>
    <section class="text-gray-600 body-font pb-10">
        <div class="container px-5 mx-auto">
            <div class="flex flex-col text-center w-full">
                <h1 class="sm:text-3xl text-2xl font-medium title-font mb-4 text-gray-900">Add Country</h1>
            </div>

            <form wire:submit='addCountry'
                class="flex lg:w-2/3 w-full sm:flex-row flex-col mx-auto px-8 sm:space-x-4 sm:space-y-0 space-y-4 sm:px-0 items-end">
                
                <!-- Name Field -->
                <div class="relative flex-grow w-full">
                    <label for="name" class="leading-7 text-sm text-gray-600">Name Country</label>
                    <input type="text" id="name" wire:model='name'
                        class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-transparent focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                    @error('name')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Flag Field -->
                <div class="relative flex-grow w-full">
                    <label for="flag" class="leading-7 text-sm text-gray-600">Flag</label>
                    <div class="flex items-center">
                        <input wire:model="flag" type="file" id="flag" 
                            class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-transparent focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                    </div>
                    @error('flag')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="text-white bg-indigo-500 border-0 py-2 px-8 focus:outline-none hover:bg-indigo-600 rounded text-lg">Save</button>
            </form>
        </div>
    </section>
</div>