@php
    $success = session('success');
    $error = session('error');
@endphp
@if ($success)
    <div role="status"
        class="mb-4 rounded-card border border-brand/20 bg-brand-soft px-4 py-3 text-sm font-medium text-brand">
        {{ $success }}</div>
@endif
@if ($error)
    <div role="alert"
        class="mb-4 rounded-card border border-danger/20 bg-danger-soft px-4 py-3 text-sm font-medium text-danger">
        {{ $error }}</div>
@endif
