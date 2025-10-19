<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Sub-Accounts') }}
            </h2>
            <a href="{{ route('subaccounts.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Add Subaccount
            </a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                @if (session('success'))
                <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
                    {{ session('success') }}
                  </div>
                @endif
                    
                <table class="w-full table-auto border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border px-4 py-2">ID</th>
                            <th class="border px-4 py-2">Business Name</th>
                            <th class="border px-4 py-2">Business Email</th>
                            <th class="border px-4 py-2">Business Phone</th>
                            <th class="border px-4 py-2">Integration</th>
                            <th class="border px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($subaccounts as $subaccount)
                            <tr>
                                <td class="border px-4 py-2">{{ $subaccount->subaccount_id }} <br> <small>COMPANY ID: {{ $subaccount->companyId }} <br> ZOHO USER ID: {{ $subaccount->zoho_id??"N/A" }}</small></td>
                                <td class="border px-4 py-2">{{ $subaccount->name }}</td>
                                <td class="border px-4 py-2">{{ $subaccount->email }}</td>
                                <td class="border px-4 py-2">{{ $subaccount->phone }}</td>
                                <td class="border px-4 py-2">
                                    <span class="bg-{{$subaccount->integration_enabled?'green':'red'}}-700 text-sm py-1 px-4 text-white font-semibold rounded-lg">{{ $subaccount->integration_enabled ? 'Enabled' : 'Disabled' }}</span>
                                </td>
                                <td class="border px-4 py-2">
                                    <a href="{{ route('subaccounts.edit', $subaccount->id) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150ss">Edit</a>
                                    <form action="{{ route('subaccounts.destroy', $subaccount->id) }}" method="POST" class="inline" onsubmit="return confirmDelete(event)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(event) {
            event.preventDefault(); // Prevent the form from submitting immediately
            if (confirm('Are you sure you want to delete this subaccount?')) {
                event.target.submit(); // If confirmed, submit the form
            }
        }
    </script>
</x-app-layout>
