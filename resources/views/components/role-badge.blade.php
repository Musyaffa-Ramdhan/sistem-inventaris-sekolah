@props(['role'])

@if ($role === 'admin')
    <span class="badge rounded-pill badge-soft-danger"><i class="bi bi-shield-check"></i> Admin</span>
@else
    <span class="badge rounded-pill badge-soft-secondary"><i class="bi bi-person"></i> User</span>
@endif
