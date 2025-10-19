<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Sub-Accounts') }}
            </h2>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <form action="{{ route('subaccounts.update', $subaccount->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <!-- Subaccount ID -->
                    <div class="mb-4">
                        <label for="subaccount_id" class="block text-sm font-medium text-gray-700">Sub-Account ID</label>
                        <input type="text" name="subaccount_id" id="subaccount_id" class="w-full border-gray-300 rounded mt-1 bg-gray-200" value="{{ $subaccount->subaccount_id }}" readonly>
                    </div>

                    <!-- Subaccount ID -->
                    <div class="mb-4">
                        <label for="zoho_id" class="block text-sm font-medium text-gray-700">ZOHO User ID</label>
                        <select name="zoho_id" id="zoho_id" class="w-full border-gray-300 rounded mt-1 @error('zoho_id') border-red-500 @enderror" {{ $subaccount->zoho_id?'readonly':'required' }}>
                            <option value="">Select User</option>
                            @foreach($zohoUsers as $user)
                            <option value="{{ $user->getId() }}" {{ old('zoho_id', $subaccount->zoho_id) == $user->getId()?'selected':'' }}>{{ $user->getFirstName()." ".$user->getLastName() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Zoho Role ID -->
                    <div class="mb-4">
                        <label for="zoho_role_id" class="block text-sm font-medium text-gray-700">ZOHO Role ID</label>
                        <select name="zoho_role_id" id="zoho_role_id" class="w-full border-gray-300 rounded mt-1 @error('zoho_id') border-red-500 @enderror" {{ $subaccount->zoho_role_id?'readonly':'required' }}>
                            <option value="">Select Role</option>
                            @foreach($zohoRoles as $role)
                            <option value="{{ $role->getId() }}" {{ old('zoho_role_id', $subaccount->zoho_role_id) == $role->getId()?'selected':'' }}>{{ $role->getName() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Integration Enabled -->
                    <div class="mb-4">
                        <label for="integration_enabled" class="block text-sm font-medium text-gray-700">Integration Enabled</label>
                        <select name="integration_enabled" id="integration_enabled" class="w-full border-gray-300 rounded mt-1">
                            <option value="1" {{ $subaccount->integration_enabled ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ !$subaccount->integration_enabled ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>
                    
                    <!-- Name -->
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" name="name" id="name" class="w-full border-gray-300 rounded mt-1 bg-gray-200" value="{{ $subaccount->name }}" disabled>
                    </div>
                    
                    <!-- Company ID -->
                    <div class="mb-4">
                        <label for="companyId" class="block text-sm font-medium text-gray-700">Company ID</label>
                        <input type="text" name="companyId" id="companyId" class="w-full border-gray-300 rounded mt-1 bg-gray-200" value="{{ $subaccount->companyId }}" disabled>
                    </div>
                    
                    <!-- Address -->
                    <div class="mb-4">
                        <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                        <input type="text" name="address" id="address" class="w-full border-gray-300 rounded mt-1 bg-gray-200" value="{{ $subaccount->address }}" disabled>
                    </div>
                    
                    <!-- City -->
                    <div class="mb-4">
                        <label for="city" class="block text-sm font-medium text-gray-700">City</label>
                        <input type="text" name="city" id="city" class="w-full border-gray-300 rounded mt-1 bg-gray-200" value="{{ $subaccount->city }}" disabled>
                    </div>
                    
                    <!-- State -->
                    <div class="mb-4">
                        <label for="state" class="block text-sm font-medium text-gray-700">State</label>
                        <input type="text" name="state" id="state" class="w-full border-gray-300 rounded mt-1 bg-gray-200" value="{{ $subaccount->state }}" disabled>
                    </div>
                    
                    <!-- Country -->
                    <div class="mb-4">
                        <label for="country" class="block text-sm font-medium text-gray-700">Country</label>
                        <input type="text" name="country" id="country" class="w-full border-gray-300 rounded mt-1 bg-gray-200" value="{{ $subaccount->country }}" disabled>
                    </div>
                    
                    <!-- Postal Code -->
                    <div class="mb-4">
                        <label for="postalCode" class="block text-sm font-medium text-gray-700">Postal Code</label>
                        <input type="text" name="postalCode" id="postalCode" class="w-full border-gray-300 rounded mt-1 bg-gray-200" value="{{ $subaccount->postalCode }}" disabled>
                    </div>
                    
                    <!-- First Name -->
                    <div class="mb-4">
                        <label for="firstName" class="block text-sm font-medium text-gray-700">First Name</label>
                        <input type="text" name="firstName" id="firstName" class="w-full border-gray-300 rounded mt-1 bg-gray-200" value="{{ $subaccount->firstName }}" disabled>
                    </div>
                    
                    <!-- Last Name -->
                    <div class="mb-4">
                        <label for="lastName" class="block text-sm font-medium text-gray-700">Last Name</label>
                        <input type="text" name="lastName" id="lastName" class="w-full border-gray-300 rounded mt-1 bg-gray-200" value="{{ $subaccount->lastName }}" disabled>
                    </div>
                    
                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email" class="w-full border-gray-300 rounded mt-1 bg-gray-200" value="{{ $subaccount->email }}" disabled>
                    </div>
                    
                    <!-- Phone -->
                    <div class="mb-4">
                        <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                        <input type="text" name="phone" id="phone" class="w-full border-gray-300 rounded mt-1 bg-gray-200" value="{{ $subaccount->phone }}" disabled>
                    </div>
                    
                    <!-- Domain -->
                    <div class="mb-4">
                        <label for="domain" class="block text-sm font-medium text-gray-700">Domain</label>
                        <input type="text" name="domain" id="domain" class="w-full border-gray-300 rounded mt-1 bg-gray-200" value="{{ $subaccount->domain }}" disabled>
                    </div>
                </div>
        
                <!-- Submit Button (disabled) -->
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Update</button>
            </form>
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
