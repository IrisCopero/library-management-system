@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-users"></i> Members Management</h1>
        <a href="{{ route('members.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Register New Member
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Members Table -->
    <div class="card">
        <div class="card-body">
            @if($members->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Member Code</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Books Allowed/Borrowed</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($members as $member)
                        <tr>
                            <td><strong>{{ $member->member_code }}</strong></td>
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->phone }}</td>
                            <td>
                                <span class="badge bg-{{ $member->status == 'ACTIVE' ? 'success' : ($member->status == 'SUSPENDED' ? 'warning' : 'danger') }}">
                                    {{ $member->status }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $member->current_borrowed }}/{{ $member->books_allowed }}</span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('members.show', $member) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('members.edit', $member) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('members.destroy', $member) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this member?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $members->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-users fa-4x text-muted mb-3"></i>
                <h4>No members registered</h4>
                <p class="text-muted">Register your first member to get started</p>
                <a href="{{ route('members.create') }}" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Register First Member
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h6 class="card-title">Total Members</h6>
                    <p class="card-text display-6">{{ \App\Models\Member::count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h6 class="card-title">Active</h6>
                    <p class="card-text display-6">{{ \App\Models\Member::where('status', 'ACTIVE')->count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h6 class="card-title">Suspended</h6>
                    <p class="card-text display-6">{{ \App\Models\Member::where('status', 'SUSPENDED')->count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h6 class="card-title">Max Books</h6>
                    <p class="card-text display-6">{{ \App\Models\Member::sum('books_allowed') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection