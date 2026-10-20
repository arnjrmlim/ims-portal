@extends('layouts.app')

@section('title', "Ticket #{$ticket->ticket_number}")

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Page header --}}
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Ticket #{{ $ticket->ticket_number }}</h2>
            <p class="text-gray-600">Created on {{ $ticket->created_at->format('F d, Y g:i A') }}</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('tickets.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-md transition-colors">
                ← Back
            </a>
            <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" class="inline"
                  onsubmit="return confirm('Are you sure you want to delete this ticket?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-md transition-colors">
                    Delete
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ── Left: ticket details ── --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Ticket Information --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Ticket Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Employee Name</p>
                        <p class="text-gray-900">{{ $ticket->employee_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Department</p>
                        <p class="text-gray-900">{{ $ticket->department }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Contact</p>
                        <p class="text-gray-900">{{ $ticket->contact ?: 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Computer Name</p>
                        <p class="text-gray-900">{{ $ticket->computer_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Category</p>
                        <p class="text-gray-900">{{ $ticket->category }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Priority</p>
                        <span class="px-2 py-1 text-xs rounded-full
                            @if($ticket->priority === 'Critical') bg-red-100 text-red-800
                            @elseif($ticket->priority === 'High') bg-orange-100 text-orange-800
                            @elseif($ticket->priority === 'Normal') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ $ticket->priority }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Status</p>
                        <span class="px-2 py-1 text-xs rounded-full
                            @if($ticket->status === 'Pending') bg-yellow-100 text-yellow-800
                            @elseif($ticket->status === 'In Progress') bg-blue-100 text-blue-800
                            @elseif($ticket->status === 'Waiting for User') bg-orange-100 text-orange-800
                            @elseif($ticket->status === 'Resolved') bg-green-100 text-green-800
                            @elseif($ticket->status === 'Closed') bg-gray-100 text-gray-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ $ticket->status }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Assigned Technician</p>
                        <p class="text-gray-900">{{ $ticket->assigned_technician ?: 'Unassigned' }}</p>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-sm font-medium text-gray-500">Description</p>
                    <p class="text-gray-900 mt-1">{!! nl2br(e($ticket->description)) !!}</p>
                </div>
                @if($ticket->admin_notes)
                    <div class="mt-4">
                        <p class="text-sm font-medium text-gray-500">Admin Notes</p>
                        <p class="text-gray-900 mt-1">{!! nl2br(e($ticket->admin_notes)) !!}</p>
                    </div>
                @endif
            </div>

            {{-- Attachments --}}
            @if($ticket->attachments->count() > 0)
                @php
                    $userAttachments  = $ticket->attachments->where('uploaded_by', 'Employee');
                    $adminAttachments = $ticket->attachments->where('uploaded_by', '!=', 'Employee');
                @endphp
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Attachments</h3>

                    {{-- User attachments --}}
                    @if($userAttachments->count() > 0)
                        <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:0.75rem;">
                            <span style="font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.05em; color:#6b7280; white-space:nowrap;">From Employee</span>
                            <div style="flex:1; height:1px; background:#e5e7eb;"></div>
                        </div>
                        <div style="display:flex; flex-direction:column; gap:0.5rem; margin-bottom:1.25rem;">
                            @foreach($userAttachments as $attachment)
                                @php
                                    $isImage     = str_starts_with($attachment->mime_type, 'image/');
                                    $previewUrl  = route('tickets.preview',  [$ticket, $attachment]);
                                    $downloadUrl = route('tickets.download', [$ticket, $attachment]);
                                @endphp
                                @include('tickets._attachment-row', compact('attachment','isImage','previewUrl','downloadUrl'))
                            @endforeach
                        </div>
                    @endif

                    {{-- Admin attachments --}}
                    @if($adminAttachments->count() > 0)
                        <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:0.75rem;">
                            <span style="font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.05em; color:#2563eb; white-space:nowrap;">From IT Admin</span>
                            <div style="flex:1; height:1px; background:#dbeafe;"></div>
                        </div>
                        <div style="display:flex; flex-direction:column; gap:0.5rem;">
                            @foreach($adminAttachments as $attachment)
                                @php
                                    $isImage     = str_starts_with($attachment->mime_type, 'image/');
                                    $previewUrl  = route('tickets.preview',  [$ticket, $attachment]);
                                    $downloadUrl = route('tickets.download', [$ticket, $attachment]);
                                @endphp
                                @include('tickets._attachment-row', compact('attachment','isImage','previewUrl','downloadUrl'))
                            @endforeach
                        </div>
                    @endif

                </div>
            @endif

            {{-- Activity Timeline --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Activity Timeline</h3>
                <div class="space-y-1">
                    @forelse($ticket->logs as $log)
                        @php
                            $parsed  = null;
                            $summary = $log->notes;
                            if ($log->notes && str_starts_with(trim($log->notes), '{')) {
                                $parsed  = json_decode($log->notes, true);
                                $summary = $parsed['summary'] ?? $log->notes;
                            }

                            $iconColor = match($log->action) {
                                'status_changed'   => '#2563eb',
                                'assigned'         => '#7c3aed',
                                'notes_updated'    => '#0891b2',
                                'attachment_added' => '#059669',
                                'ticket_updated'   => '#d97706',
                                default            => '#6b7280',
                            };
                            $iconBg = match($log->action) {
                                'status_changed'   => '#dbeafe',
                                'assigned'         => '#ede9fe',
                                'notes_updated'    => '#cffafe',
                                'attachment_added' => '#d1fae5',
                                'ticket_updated'   => '#fef3c7',
                                default            => '#f3f4f6',
                            };
                            $actionLabel = match($log->action) {
                                'status_changed'   => 'Status Changed',
                                'assigned'         => 'Assignment',
                                'notes_updated'    => 'Notes Updated',
                                'attachment_added' => 'Attachment Added',
                                'ticket_updated'   => 'Ticket Updated',
                                'created'          => 'Ticket Created',
                                default            => ucwords(str_replace('_', ' ', $log->action)),
                            };
                        @endphp

                        <div style="display:flex; align-items:flex-start; gap:0.75rem; padding:0.625rem 0.75rem; border-radius:0.5rem; cursor:{{ $parsed ? 'pointer' : 'default' }}; transition:background 0.12s;"
                             @if($parsed)
                                 onmouseover="this.style.background='#f8fafc';"
                                 onmouseout="this.style.background='';"
                                 onclick="openTimelineModal({{ json_encode([
                                     'action'  => $actionLabel,
                                     'admin'   => $log->admin,
                                     'date'    => $log->created_at->format('F d, Y g:i A'),
                                     'summary' => $summary,
                                     'changes' => $parsed['changes'] ?? [],
                                 ]) }})"
                             @endif>

                            {{-- Icon --}}
                            <div style="flex-shrink:0; width:32px; height:32px; border-radius:50%; background:{{ $iconBg }}; display:flex; align-items:center; justify-content:center; margin-top:0.1rem;">
                                @if($log->action === 'status_changed')
                                    <svg style="width:15px;height:15px;" fill="none" stroke="{{ $iconColor }}" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                                @elseif($log->action === 'assigned')
                                    <svg style="width:15px;height:15px;" fill="none" stroke="{{ $iconColor }}" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                @elseif($log->action === 'notes_updated')
                                    <svg style="width:15px;height:15px;" fill="none" stroke="{{ $iconColor }}" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                                @elseif($log->action === 'attachment_added')
                                    <svg style="width:15px;height:15px;" fill="none" stroke="{{ $iconColor }}" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13"/></svg>
                                @elseif($log->action === 'ticket_updated')
                                    <svg style="width:15px;height:15px;" fill="none" stroke="{{ $iconColor }}" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75m-3.75-6H12m3-3H6.75A2.25 2.25 0 004.5 8.25v9a2.25 2.25 0 002.25 2.25h10.5A2.25 2.25 0 0019.5 17.25v-9a2.25 2.25 0 00-2.25-2.25H15m-3-3V3m0 0l-1.5 1.5M12 3l1.5 1.5"/></svg>
                                @else
                                    <svg style="width:15px;height:15px;" fill="none" stroke="{{ $iconColor }}" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @endif
                            </div>

                            {{-- Content --}}
                            <div style="flex:1; min-width:0;">
                                <div style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem;">
                                    <p style="font-size:0.875rem; font-weight:600; color:#111827; margin:0;">{{ $actionLabel }}</p>
                                    @if($parsed)
                                        <svg style="width:14px;height:14px;color:#9ca3af;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                    @endif
                                </div>
                                <p style="font-size:0.8rem; color:#4b5563; margin:0.1rem 0 0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $summary }}</p>
                                <p style="font-size:0.72rem; color:#9ca3af; margin:0.2rem 0 0;">
                                    {{ $log->admin }} &nbsp;·&nbsp; {{ $log->created_at->format('M d, Y g:i A') }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">No activity recorded</p>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- ── Right: combined update form ── --}}
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Update Ticket</h3>

                <form method="POST" action="{{ route('tickets.update', $ticket) }}"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">

                        {{-- Status --}}
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" id="status" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="Pending"          {{ $ticket->status === 'Pending'          ? 'selected' : '' }}>Pending</option>
                                <option value="In Progress"      {{ $ticket->status === 'In Progress'      ? 'selected' : '' }}>In Progress</option>
                                <option value="Waiting for User" {{ $ticket->status === 'Waiting for User' ? 'selected' : '' }}>Waiting for User</option>
                                <option value="Resolved"         {{ $ticket->status === 'Resolved'         ? 'selected' : '' }}>Resolved</option>
                                <option value="Closed"           {{ $ticket->status === 'Closed'           ? 'selected' : '' }}>Closed</option>
                                <option value="Cancelled"        {{ $ticket->status === 'Cancelled'        ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        {{-- Assign To --}}
                        <div>
                            <label for="assigned_technician" class="block text-sm font-medium text-gray-700 mb-1">Assign To</label>
                            <input type="text" name="assigned_technician" id="assigned_technician"
                                   value="{{ old('assigned_technician', $ticket->assigned_technician) }}"
                                   placeholder="Technician name"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        {{-- Admin Notes --}}
                        <div>
                            <label for="admin_notes" class="block text-sm font-medium text-gray-700 mb-1">Admin Notes</label>
                            <textarea name="admin_notes" id="admin_notes" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('admin_notes', $ticket->admin_notes) }}</textarea>
                        </div>

                        {{-- Divider --}}
                        <div style="border-top:1px solid #e5e7eb; padding-top:1rem;">
                            <label style="display:block; font-size:0.875rem; font-weight:500; color:#374151; margin-bottom:0.5rem;">
                                Attach File <span style="color:#9ca3af; font-weight:400;">(optional)</span>
                            </label>

                            {{-- Drop zone --}}
                            <div id="drop-zone"
                                 onclick="document.getElementById('attachment').click()"
                                 style="border:2px dashed #d1d5db; border-radius:0.5rem; padding:1.25rem 1rem; text-align:center; cursor:pointer; transition:border-color 0.15s, background 0.15s;">

                                <input type="file" name="attachment" id="attachment"
                                       accept="image/jpeg,image/png,image/gif,image/webp,application/pdf,.doc,.docx,.xls,.xlsx"
                                       style="display:none;"
                                       onchange="handleFileSelect(this)">

                                {{-- Default state --}}
                                <div id="drop-default">
                                    <svg style="width:32px; height:32px; color:#9ca3af; margin:0 auto 0.5rem; display:block;" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                                    </svg>
                                    <p style="font-size:0.875rem; color:#6b7280; margin:0;">
                                        <span style="font-weight:600; color:#2563eb;">Click to upload</span> or drag and drop
                                    </p>
                                    <p style="font-size:0.75rem; color:#9ca3af; margin:0.25rem 0 0;">Images, PDF, Word, Excel — max 5 MB</p>
                                </div>

                                {{-- Selected state --}}
                                <div id="drop-selected" style="display:none; align-items:center; justify-content:space-between;">
                                    <div style="display:flex; align-items:center; gap:0.75rem; min-width:0; flex:1;">
                                        <div style="flex-shrink:0; width:36px; height:36px; border-radius:0.5rem; background:#dbeafe; display:flex; align-items:center; justify-content:center;">
                                            <svg style="width:20px; height:20px;" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                            </svg>
                                        </div>
                                        <div style="min-width:0; text-align:left;">
                                            <p id="file-name" style="font-size:0.875rem; font-weight:600; color:#1f2937; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin:0;"></p>
                                            <p id="file-size" style="font-size:0.75rem; color:#9ca3af; margin:0;"></p>
                                        </div>
                                    </div>
                                    <button type="button" onclick="clearFile(event)"
                                            style="flex-shrink:0; margin-left:0.75rem; background:none; border:none; cursor:pointer; color:#9ca3af; padding:0.25rem; line-height:1;">
                                        <svg style="width:18px; height:18px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md transition-colors">
                            Save Changes
                        </button>

                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
{{-- Timeline detail modal --}}
<div id="timeline-modal"
     style="display:none; position:fixed; inset:0; z-index:60; background:rgba(15,23,42,0.6); backdrop-filter:blur(2px);"
     onclick="closeTimelineModal(event)">
    <div style="height:100%; display:flex; align-items:center; justify-content:center; padding:1rem;">
        <div style="background:#fff; border-radius:1rem; box-shadow:0 24px 64px rgba(0,0,0,0.2); width:100%; max-width:480px; overflow:hidden;"
             onclick="event.stopPropagation()">

            {{-- Header --}}
            <div style="display:flex; align-items:center; justify-content:space-between; padding:1rem 1.25rem; border-bottom:1px solid #f1f5f9;">
                <div>
                    <p id="tl-action" style="font-size:0.95rem; font-weight:700; color:#111827; margin:0;"></p>
                    <p id="tl-meta"   style="font-size:0.75rem; color:#94a3b8; margin:0.15rem 0 0;"></p>
                </div>
                <button onclick="closeTimelineModal()"
                        style="background:#f1f5f9; border:none; border-radius:0.5rem; width:32px; height:32px; cursor:pointer; font-size:1rem; color:#64748b; display:flex; align-items:center; justify-content:center; flex-shrink:0; margin-left:1rem;">✕</button>
            </div>

            {{-- Changes --}}
            <div id="tl-changes" style="padding:1.25rem; display:flex; flex-direction:column; gap:0.75rem; max-height:400px; overflow-y:auto;"></div>

            {{-- Footer --}}
            <div style="padding:0.875rem 1.25rem; border-top:1px solid #f1f5f9; display:flex; justify-content:flex-end;">
                <button onclick="closeTimelineModal()"
                        style="padding:0.5rem 1.25rem; border-radius:0.625rem; border:1px solid #e2e8f0; background:#fff; color:#64748b; font-size:0.85rem; font-weight:600; cursor:pointer;">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
{{-- Attachment preview modal --}}
<div id="attachment-modal"
     style="display:none; position:fixed; inset:0; z-index:50; background:rgba(15,23,42,0.7); backdrop-filter:blur(3px);"
     onclick="closeAttachmentModal(event)">
    <div style="height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:1rem;">

        {{-- Modal card --}}
        <div id="attachment-card"
             style="background:#fff; border-radius:1rem; box-shadow:0 24px 64px rgba(0,0,0,0.3); width:100%; max-width:680px; overflow:hidden;"
             onclick="event.stopPropagation()">

            {{-- Header --}}
            <div style="display:flex; align-items:center; justify-content:space-between; padding:1rem 1.25rem; border-bottom:1px solid #f1f5f9;">
                <div style="min-width:0;">
                    <p id="att-name" style="font-size:0.9rem; font-weight:700; color:#1e293b; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"></p>
                    <p id="att-size" style="font-size:0.75rem; color:#94a3b8; margin-top:0.1rem;"></p>
                </div>
                <button onclick="closeAttachmentModal()"
                        style="flex-shrink:0; margin-left:1rem; background:#f1f5f9; border:none; border-radius:0.5rem; width:32px; height:32px; cursor:pointer; font-size:1rem; color:#64748b; display:flex; align-items:center; justify-content:center;">
                    ✕
                </button>
            </div>

            {{-- Image preview --}}
            <div id="att-image-wrap" style="background:#f8fafc; display:flex; align-items:center; justify-content:center; max-height:480px; overflow:auto;">
                <img id="att-img" src="" alt=""
                     style="max-width:100%; max-height:480px; object-fit:contain; display:block;">
            </div>

            {{-- Non-image placeholder --}}
            <div id="att-file-wrap" style="display:none; padding:3rem 2rem; text-align:center; background:#f8fafc;">
                <div style="width:56px; height:56px; background:#dbeafe; border-radius:0.875rem; display:flex; align-items:center; justify-content:center; margin:0 auto 1rem;">
                    <svg style="width:28px; height:28px; color:#2563eb;" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                    </svg>
                </div>
                <p style="font-size:0.9rem; color:#64748b;">Preview not available for this file type.</p>
            </div>

            {{-- Footer --}}
            <div style="padding:1rem 1.25rem; border-top:1px solid #f1f5f9; display:flex; justify-content:flex-end; gap:0.75rem;">
                <button onclick="closeAttachmentModal()"
                        style="padding:0.55rem 1.25rem; border-radius:0.625rem; border:1px solid #e2e8f0; background:#fff; color:#64748b; font-size:0.85rem; font-weight:600; cursor:pointer;">
                    Close
                </button>
                <a id="att-download" href="#"
                   style="padding:0.55rem 1.25rem; border-radius:0.625rem; background:#2563eb; color:#fff; font-size:0.85rem; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:0.4rem;">
                    <svg style="width:15px; height:15px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                    </svg>
                    Download
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function openAttachmentModal(data) {
    document.getElementById('att-name').textContent     = data.name;
    document.getElementById('att-size').textContent     = data.size;
    document.getElementById('att-download').href        = data.downloadUrl;

    if (data.isImage) {
        document.getElementById('att-image-wrap').style.display = 'flex';
        document.getElementById('att-file-wrap').style.display  = 'none';
        document.getElementById('att-img').src = data.previewUrl;
    } else {
        document.getElementById('att-image-wrap').style.display = 'none';
        document.getElementById('att-file-wrap').style.display  = 'block';
    }

    document.getElementById('attachment-modal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeAttachmentModal(e) {
    if (e && e.target !== document.getElementById('attachment-modal')) return;
    document.getElementById('attachment-modal').style.display = 'none';
    document.getElementById('att-img').src = '';
    document.body.style.overflow = '';
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        document.getElementById('attachment-modal').style.display = 'none';
        document.getElementById('att-img').src = '';
        document.body.style.overflow = '';
        document.getElementById('timeline-modal').style.display = 'none';
    }
});

function openTimelineModal(data) {
    document.getElementById('tl-action').textContent = data.action;
    document.getElementById('tl-meta').textContent   = data.admin + '  ·  ' + data.date;

    const container = document.getElementById('tl-changes');
    container.innerHTML = '';

    if (data.changes && data.changes.length) {
        data.changes.forEach(c => {
            const wrap = document.createElement('div');
            wrap.style.cssText = 'background:#f8fafc; border:1px solid #e2e8f0; border-radius:0.625rem; padding:0.875rem 1rem;';

            const label = document.createElement('p');
            label.style.cssText = 'font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:#94a3b8; margin:0 0 0.5rem;';
            label.textContent = c.field;
            wrap.appendChild(label);

            const row = document.createElement('div');
            row.style.cssText = 'display:flex; align-items:center; gap:0.75rem; flex-wrap:wrap;';

            // FROM
            const from = document.createElement('div');
            from.style.cssText = 'flex:1; min-width:0; background:#fef2f2; border:1px solid #fecaca; border-radius:0.5rem; padding:0.5rem 0.75rem;';
            from.innerHTML = '<p style="font-size:0.65rem;font-weight:700;color:#ef4444;margin:0 0 0.15rem;text-transform:uppercase;">Before</p>'
                           + '<p style="font-size:0.85rem;font-weight:600;color:#1f2937;margin:0;word-break:break-word;">' + escHtml(c.from) + '</p>';

            // ARROW
            const arrow = document.createElement('div');
            arrow.style.cssText = 'flex-shrink:0; color:#9ca3af; font-size:1rem;';
            arrow.textContent = '→';

            // TO
            const to = document.createElement('div');
            to.style.cssText = 'flex:1; min-width:0; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:0.5rem; padding:0.5rem 0.75rem;';
            to.innerHTML = '<p style="font-size:0.65rem;font-weight:700;color:#16a34a;margin:0 0 0.15rem;text-transform:uppercase;">After</p>'
                         + '<p style="font-size:0.85rem;font-weight:600;color:#1f2937;margin:0;word-break:break-word;">' + escHtml(c.to) + '</p>';

            row.appendChild(from);
            row.appendChild(arrow);
            row.appendChild(to);
            wrap.appendChild(row);
            container.appendChild(wrap);
        });
    } else {
        container.innerHTML = '<p style="font-size:0.875rem;color:#6b7280;text-align:center;padding:1rem 0;">' + escHtml(data.summary) + '</p>';
    }

    document.getElementById('timeline-modal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeTimelineModal(e) {
    if (e && e.target !== document.getElementById('timeline-modal')) return;
    document.getElementById('timeline-modal').style.display = 'none';
    document.body.style.overflow = '';
}

function escHtml(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/\n/g,'<br>');
}
</script>
<script>
function handleFileSelect(input) {
    if (!input.files || !input.files[0]) return;
    showFile(input.files[0]);
}

function showFile(file) {
    document.getElementById('drop-default').style.display = 'none';
    const sel = document.getElementById('drop-selected');
    sel.style.display = 'flex';
    document.getElementById('file-name').textContent = file.name;
    const kb = file.size / 1024;
    document.getElementById('file-size').textContent = kb >= 1024
        ? (kb / 1024).toFixed(2) + ' MB'
        : kb.toFixed(1) + ' KB';
    const zone = document.getElementById('drop-zone');
    zone.style.borderColor = '#3b82f6';
    zone.style.background  = '#eff6ff';
}

function clearFile(e) {
    e.stopPropagation();
    document.getElementById('attachment').value = '';
    document.getElementById('drop-selected').style.display = 'none';
    document.getElementById('drop-default').style.display  = 'block';
    const zone = document.getElementById('drop-zone');
    zone.style.borderColor = '#d1d5db';
    zone.style.background  = '';
}

const zone = document.getElementById('drop-zone');
zone.addEventListener('dragover',  e => { e.preventDefault(); zone.style.borderColor='#3b82f6'; zone.style.background='#eff6ff'; });
zone.addEventListener('dragleave', e => { if (!zone.contains(e.relatedTarget)) { zone.style.borderColor='#d1d5db'; zone.style.background=''; } });
zone.addEventListener('drop', e => {
    e.preventDefault();
    const file = e.dataTransfer.files[0];
    if (!file) return;
    const dt = new DataTransfer();
    dt.items.add(file);
    document.getElementById('attachment').files = dt.files;
    showFile(file);
});
</script>
@endpush
