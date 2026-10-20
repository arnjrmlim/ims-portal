@extends('layouts.app')

@section('title', 'Create Ticket')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900">Create New Ticket</h2>
        <p class="text-gray-600">Submit a new IT support request</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="employee_name" class="block text-sm font-medium text-gray-700 mb-1">
                        Employee Name <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="employee_name"
                        id="employee_name"
                        value="{{ old('employee_name') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >
                    @error('employee_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="department" class="block text-sm font-medium text-gray-700 mb-1">
                        Department <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="department"
                        id="department"
                        value="{{ old('department') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >
                    @error('department')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="contact" class="block text-sm font-medium text-gray-700 mb-1">
                        Contact Email
                    </label>
                    <input
                        type="email"
                        name="contact"
                        id="contact"
                        value="{{ old('contact') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                    @error('contact')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="computer_name" class="block text-sm font-medium text-gray-700 mb-1">
                        Computer Name <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            type="text"
                            name="computer_name"
                            id="computer_name"
                            value="{{ old('computer_name', request('pc') ?? '') }}"
                            placeholder="Detecting..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50 text-gray-600 cursor-not-allowed"
                            readonly
                            required
                        >
                        <span id="pc-status" class="absolute inset-y-0 right-3 flex items-center text-xs text-gray-400"></span>
                    </div>
                    @error('computer_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p id="pc-hint" class="text-xs text-gray-400 mt-1">Auto-detected from your connection.</p>
                </div>

                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1">
                        Category <span class="text-red-500">*</span>
                    </label>
                    <select
                        name="category"
                        id="category"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >
                        <option value="">Select Category</option>
                        <option value="Hardware" {{ old('category') === 'Hardware' ? 'selected' : '' }}>Hardware</option>
                        <option value="Software" {{ old('category') === 'Software' ? 'selected' : '' }}>Software</option>
                        <option value="Network" {{ old('category') === 'Network' ? 'selected' : '' }}>Network</option>
                        <option value="Printer" {{ old('category') === 'Printer' ? 'selected' : '' }}>Printer</option>
                        <option value="Email" {{ old('category') === 'Email' ? 'selected' : '' }}>Email</option>
                        <option value="Account" {{ old('category') === 'Account' ? 'selected' : '' }}>Account</option>
                        <option value="Other" {{ old('category') === 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('category')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="priority" class="block text-sm font-medium text-gray-700 mb-1">
                        Priority <span class="text-red-500">*</span>
                    </label>
                    <select
                        name="priority"
                        id="priority"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >
                        <option value="">Select Priority</option>
                        <option value="Low" {{ old('priority') === 'Low' ? 'selected' : '' }}>Low</option>
                        <option value="Normal" {{ old('priority') === 'Normal' ? 'selected' : '' }}>Normal</option>
                        <option value="High" {{ old('priority') === 'High' ? 'selected' : '' }}>High</option>
                        <option value="Critical" {{ old('priority') === 'Critical' ? 'selected' : '' }}>Critical</option>
                    </select>
                    @error('priority')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                    Description <span class="text-red-500">*</span>
                </label>
                <textarea
                    name="description"
                    id="description"
                    rows="5"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                >{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6">
                <label for="screenshot" class="block text-sm font-medium text-gray-700 mb-1">
                    Screenshot / Attachment
                </label>
                <input
                    type="file"
                    name="screenshot"
                    id="screenshot"
                    accept="image/jpeg,image/png,image/gif,image/webp"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                <p class="text-xs text-gray-500 mt-1">Accepted formats: JPEG, PNG, GIF, WebP (Max 5MB)</p>
                @error('screenshot')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 flex items-center justify-end space-x-4">
                @auth
                    <a href="{{ route('tickets.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-md transition-colors">
                        Cancel
                    </a>
                @else
                    <a href="{{ route('tickets.my') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-md transition-colors">
                        Cancel
                    </a>
                @endauth
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md transition-colors">
                    Create Ticket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const input  = document.getElementById('computer_name');
    const status = document.getElementById('pc-status');
    const hint   = document.getElementById('pc-hint');

    // If a ?pc= param was passed (e.g. from the GPO launcher), trust it and stop
    if (input.value.trim() !== '') return;

    fetch('{{ route("tickets.computer-name") }}')
        .then(r => r.json())
        .then(data => {
            if (data.computer_name) {
                input.value = data.computer_name;
                status.textContent = '✓ auto-detected';
                status.classList.add('text-green-500');
                hint.textContent = 'Auto-detected from your connection.';
            } else {
                status.textContent = '⚠ not detected';
                status.classList.add('text-yellow-500');
                hint.textContent = 'Could not auto-detect. Please contact IT support.';
                hint.classList.add('text-yellow-500');
            }
        })
        .catch(() => {
            status.textContent = '⚠ not detected';
            hint.textContent = 'Could not auto-detect. Please contact IT support.';
            hint.classList.add('text-yellow-500');
        });
}());
</script>
@endpush
