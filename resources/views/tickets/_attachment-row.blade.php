<div style="display:flex; align-items:center; justify-content:space-between; padding:0.75rem; background:#f9fafb; border-radius:0.5rem; border:1px solid #f3f4f6; cursor:pointer; transition:border-color 0.15s, background 0.15s;"
     onmouseover="this.style.background='#eff6ff'; this.style.borderColor='#bfdbfe';"
     onmouseout="this.style.background='#f9fafb'; this.style.borderColor='#f3f4f6';"
     onclick="openAttachmentModal({{ json_encode([
         'name'        => $attachment->original,
         'size'        => number_format($attachment->size_bytes / 1024, 1) . ' KB',
         'isImage'     => $isImage,
         'previewUrl'  => $previewUrl,
         'downloadUrl' => $downloadUrl,
     ]) }})">
    <div style="display:flex; align-items:center; min-width:0;">
        @if($isImage)
            <div style="width:40px; height:40px; border-radius:0.375rem; overflow:hidden; background:#e5e7eb; margin-right:0.75rem; flex-shrink:0;">
                <img src="{{ $previewUrl }}" alt="{{ $attachment->original }}"
                     style="width:100%; height:100%; object-fit:cover; display:block;">
            </div>
        @else
            <div style="width:40px; height:40px; border-radius:0.375rem; background:#dbeafe; display:flex; align-items:center; justify-content:center; margin-right:0.75rem; flex-shrink:0;">
                <svg style="width:20px; height:20px;" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                </svg>
            </div>
        @endif
        <div style="min-width:0;">
            <p style="font-size:0.875rem; font-weight:500; color:#111827; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin:0;">{{ $attachment->original }}</p>
            <p style="font-size:0.75rem; color:#9ca3af; margin:0.1rem 0 0;">{{ number_format($attachment->size_bytes / 1024, 1) }} KB &nbsp;·&nbsp; {{ $attachment->uploaded_by }}</p>
        </div>
    </div>
    <svg style="width:16px; height:16px; color:#9ca3af; flex-shrink:0; margin-left:0.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
</div>
