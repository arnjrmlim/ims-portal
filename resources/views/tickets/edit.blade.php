@extends('layouts.app')

@section('title', "Edit Ticket #{$ticket->ticket_number}")

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Edit Ticket #{{ $ticket->ticket_number }}</h2>
            <p class="text-gray-600">Update ticket information</p>
        </div>
        <a href="{{ route('tickets.show', $ticket) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-md transition-colors">
            Cancel
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('tickets.update', $ticket) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select
                        name="status"
                        id="status"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >
                        <option value="Pending" {{ $ticket->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="In Progress" {{ $ticket->status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="Waiting for User" {{ $ticket->status === 'Waiting for User' ? 'selected' : '' }}>Waiting for User</option>
                        <option value="Resolved" {{ $ticket->status === 'Resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="Closed" {{ $ticket->status === 'Closed' ? 'selected' : '' }}>Closed</option>
                        <option value="Cancelled" {{ $ticket->status === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="assigned_technician" class="block text-sm font-medium text-gray-700 mb-1">
                        Assigned Technician
                    </label>
                    <input
                        type="text"
                        name="assigned_technician"
                        id="assigned_technician"
                        value="{{ old('assigned_technician', $ticket->assigned_technician) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                    @error('assigned_technician')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6">
                <label for="admin_notes" class="block text-sm font-medium text-gray-700 mb-1">
                    Admin Notes
                </label>
                <textarea
                    name="admin_notes"
                    id="admin_notes"
                    rows="5"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                >{{ old('admin_notes', $ticket->admin_notes) }}</textarea>
                @error('admin_notes')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 bg-gray-50 p-4 rounded-md">
                <h4 class="text-sm font-medium text-gray-700 mb-2">Current Ticket Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Employee: <span class="text-gray-900">{{ $ticket->employee_name }}</span></p>
                        <p class="text-gray-500">Department: <span class="text-gray-900">{{ $ticket->department }}</span></p>
                        <p class="text-gray-500">Computer: <span class="text-gray-900">{{ $ticket->computer_name }}</span></p>
                    </div>
                    <div>
                        <p class="text-gray-500">Category: <span class="text-gray-900">{{ $ticket->category }}</span></p>
                        <p class="text-gray-500">Priority: <span class="text-gray-900">{{ $ticket->priority }}</span></p>
                        <p class="text-gray-500">Created: <span class="text-gray-900">{{ $ticket->created_at->format('M d, Y g:i A') }}</span></p>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end space-x-4">
                <a href="{{ route('tickets.show', $ticket) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-md transition-colors">
                    Cancel
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md transition-colors">
                    Update Ticket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
