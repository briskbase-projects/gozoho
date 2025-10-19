<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('settings.update') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @csrf
                        @method('PUT')
                    
                        @foreach ($settings as $key => $value)
                            @if(in_array($key, ["HEADING", "ZOHO_HEADING"]))
                                <h2 class="font-bold col-span-2 mt-3">{{ $value }}</h2>
                                @continue
                            @endif
                            <div>
                                
                    
                                @if ($key === 'ZOHO_SANDBOX')
                                    <br>
                                    <label for="{{ $key }}" class="block text-sm font-medium text-gray-700">
                                    <input type="checkbox" name="{{ $key }}" id="{{ $key }}" value="{{ $value }}"
                                        class="mt-1 h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
                                        {{ $value == 'true' ? 'checked' : '' }}> &nbsp; {{ ucwords(str_replace('_', ' ', strtolower($key))) }}
                                    </label>  
                                @else
                                    <label for="{{ $key }}" class="block text-sm font-medium text-gray-700">
                                        {{ ucwords(str_replace('_', ' ', strtolower($key))) }}
                                    </label>
                                    <input type="text" name="{{ $key }}" id="{{ $key }}" value="{{ $value }}"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                    >
                                @endif
                    
                                @error($key)
                                    <span class="text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>
                        @endforeach
                    
                        <div>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Update Settings
                            </button>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
