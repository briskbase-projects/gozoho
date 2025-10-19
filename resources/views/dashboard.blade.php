<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Cards Section -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Card 1: Zoho Modules -->
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-700">Total Sub-Accounts</h3>
                    <p class="mt-4 text-4xl font-bold text-gray-800">{{ $totalSubaccounts }}</p>
                </div>

                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-700">Total Active Integrations</h3>
                    <p class="mt-4 text-4xl font-bold text-gray-800">{{ $activeSubaccounts }}</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-2">
                    <!-- Card 3: GHL & Zoho Connection -->
                    <div class="bg-{{ $ghlSetting?'green':'red' }}-600 shadow rounded-lg p-6 space-y-6">
                        <!-- GHL Card -->
                        <div>
                            <h3 class="text-md font-bold text-white">
                                GHL Connection
                            </h3>
                            @if($ghlSetting)
                                <form action="{{ route('ghl.disconnect') }}" method="POST" onsubmit="return confirmDelete(event, 'Are you sure you want to disconnect the GoHighLevel account.')">
                                    @csrf
                                    <button type="submit" class="mt-4 inline-flex items-center px-3 py-1 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-200 transition duration-300 text-sm">
                                        Disconnect
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('redirect.ghl') }}" class="mt-4 inline-flex items-center px-3 py-1 bg-blue-600 text-white rounded-md hover:bg-blue-500 transition duration-300 text-sm">
                                    Connect GHL
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="bg-{{ $zohoSetting?'green':'red' }}-600 shadow rounded-lg p-6 space-y-6">
                        <!-- Zoho Card -->
                        <div>
                            <h3 class="text-md font-bold text-white">
                                Zoho Connection
                            </h3>
                            @if($zohoSetting)
                                <form action="{{ route('zoho.disconnect') }}" method="POST" onsubmit="return confirmDelete(event, 'Are you sure you want to disconnect the Zoho account.')">
                                    @csrf
                                    <button type="submit" class="mt-4 inline-flex items-center px-3 py-1 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-200 transition duration-300 text-sm">
                                        Disconnect
                                    </button>
                                </form>
                            @else
                                <a href="#" class="mt-4 inline-flex items-center px-3 py-1 bg-gray-600 text-white rounded-md hover:bg-gray-500 transition duration-300 text-sm">
                                    Connect Zoho
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>



            <!-- Table Section -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Zoho Modules</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                ID
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Name
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <!-- Sample Rows -->
                        @foreach ($modules as $module)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $module->getId() }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $module->getApiName() }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        {{ $module->getStatus() }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <script>
        function confirmDelete(event, msg) {
            event.preventDefault(); // Prevent the form from submitting immediately
            if (confirm(msg)) {
                event.target.submit(); // If confirmed, submit the form
            }
        }
    </script>
</x-app-layout>
