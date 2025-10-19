<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Add Sub-Accounts') }}
            </h2>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                @if (session('error'))
                <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400" role="alert">
                    {{ session('error') }}
                    </div>
                @endif
                <form action="{{ route('subaccounts.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    @csrf
                    <div class="mb-4">
                        <label for="subaccount_id" class="block text-sm font-medium text-gray-700">Sub-Account ID*</label>
                        <input type="text" name="subaccount_id" id="subaccount_id" class="w-full border-gray-300 rounded mt-1 @error('subaccount_id') border-red-500 @enderror" value="{{ old('subaccount_id') }}" required>
                        @error('subaccount_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="zoho_id" class="block text-sm font-medium text-gray-700">ZOHO User ID*</label>
                        <select name="zoho_id" id="zoho_id" class="w-full border-gray-300 rounded mt-1 @error('zoho_id') border-red-500 @enderror">
                            <option value="">Select User</option>
                            @foreach($zohoUsers as $user)
                            <option value="{{ $user->getId() }}" {{ old('zoho_id') == $user->getId()?'selected':'' }}>{{ $user->getFirstName()." ".$user->getLastName() }}</option>
                            @endforeach
                        </select>
                        @error('zoho_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="zoho_role_id" class="block text-sm font-medium text-gray-700">ZOHO User ID*</label>
                        <select name="zoho_role_id" id="zoho_role_id" class="w-full border-gray-300 rounded mt-1 @error('zoho_role_id') border-red-500 @enderror">
                            <option value="">Select Role</option>
                            @foreach($zohoRoles as $role)
                            <option value="{{ $role->getId() }}" {{ old('zoho_role_id') == $role->getId()?'selected':'' }}>{{ $role->getName() }}</option>
                            @endforeach
                        </select>
                        @error('zoho_role_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="integration_enabled" class="block text-sm font-medium text-gray-700">Integration Enabled</label>
                        <select name="integration_enabled" id="integration_enabled" class="w-full border-gray-300 rounded mt-1">
                            <option value="1">Enabled</option>
                            <option value="0">Disabled</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <button type="submit" class="inline-flex items-center px-6 py-3 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('api_key');
            const eyeIcon = document.getElementById('eye_icon');
    
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = `
                    <path fill-rule="evenodd" d="M10 2C5.456 2 1.942 4.952 0 8.5c1.942 3.548 5.456 6.5 10 6.5s8.058-2.952 10-6.5C18.058 4.952 14.544 2 10 2zM10 4c3.866 0 7 3.134 7 7 0 2.94-3.134 6-7 6s-7-3.06-7-6c0-3.866 3.134-7 7-7zm0 2c-1.866 0-3.5 1.104-4.337 2.663A3.01 3.01 0 0010 11a3.01 3.01 0 004.337-2.337C13.5 7.104 11.866 6 10 6z" clip-rule="evenodd" />
                `;
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = `
                    <path d="M10 3a7 7 0 00-7 7c0 3.866 4.03 7 7 7s7-3.134 7-7a7 7 0 00-7-7zm0 2a5 5 0 015 5c0 2.457-2.243 4.5-5 4.5s-5-2.043-5-4.5a5 5 0 015-5zm0 2a3 3 0 100 6 3 3 0 000-6z" />
                `;
            }
        }
    </script>
</x-app-layout>
