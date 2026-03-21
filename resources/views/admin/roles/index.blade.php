@extends('layouts.admin')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="fw-bold">Roles & Permissions</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('admin.roles.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Role</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="admin-card">
    <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">All Roles</h5>
        <a href="{{ route('admin.roles.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add Role
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th width="200">Role Name</th>
                        <th width="150">Slug</th>
                        <th>Permissions</th>
                        <th width="120" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td><span class="theme-text-bold">{{ $role->name }}</span></td>
                            <td><code class="small text-primary bg-light px-2 py-1 rounded">{{ $role->slug }}</code></td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($role->permissions->take(4) as $permission)
                                        <span class="badge badge-soft badge-soft-info">{{ $permission->name }}</span>
                                    @endforeach
                                    @if($role->permissions->count() > 4)
                                        <span class="badge badge-soft badge-soft-secondary">+{{ $role->permissions->count() - 4 }} more</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.roles.edit', $role->id) }}" class="action-btn action-btn-primary" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this role?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-btn-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="py-4">
                                    <i class="bi bi-shield-lock fs-1 text-muted opacity-25 d-block mb-3"></i>
                                    <h6 class="text-muted fw-normal">No roles defined yet.</h6>
                                    <a href="{{ route('admin.roles.create') }}" class="btn btn-sm btn-primary mt-2">Create First Role</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-transparent border-0 px-4 py-3">
        {{ $roles->links('pagination::custom') }}
    </div>
</div>
@endsection
