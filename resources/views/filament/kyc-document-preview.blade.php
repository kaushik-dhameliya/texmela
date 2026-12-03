@php
    $extension = strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION));
@endphp

<div class="flex justify-center">
    @if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true))
        <img
            src="{{ $previewUrl }}"
            alt="KYC document"
            style="display:block;max-width:100%;max-height:65vh;border-radius:8px;border:1px solid #e5e7eb;object-fit:contain;margin:auto;"
        >
    @elseif ($extension === 'pdf')
        <iframe
            src="{{ $previewUrl }}"
            title="KYC document preview"
            style="display:block;width:100%;height:65vh;border-radius:8px;border:1px solid #e5e7eb;background:#fff;"
        ></iframe>
    @else
        <a href="{{ $previewUrl }}" target="_blank" class="fi-link">
            Open document preview
        </a>
    @endif
</div>