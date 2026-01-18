@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-user"></i> Member Details: {{ $member->name }}
                    </h4>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Member Code:</div>
                        <div class="col-md-8">
                            <span class="badge bg-primary">{{ $member->member_code }}</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Full Name:</div>
                        <div class="col-md-8">{{ $member->name }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Email:</div>
                        <div class="col-md-8">{{ $member->email }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Phone:</div>
                        <div class="col-md-8">{{ $member->phone }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Address:</div>
                        <div class="col-md-8">{{ $member->address }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Join Date:</div>
                        <div class="col-md-8">{{ $member->join_date->format('F d, Y') }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Status:</div>
                        <div class="col-md-8">
                            <span class="badge bg-{{ $member->status == 'ACTIVE' ? 'success' : ($member->status == 'SUSPENDED' ? 'warning' : 'danger') }}">
                                {{ $member->status }}
                            </span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Books Allowed:</div>
                        <div class="col-md-8">{{ $member->books_allowed }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Currently Borrowed:</div>
                        <div class="col-md-8">
                            <span class="badge bg-{{ $member->current_borrowed > 0 ? 'warning' : 'success' }}">
                                {{ $member->current_borrowed }} book(s)
                            </span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Remaining Capacity:</div>
                        <div class="col-md-8">
                            @php
                                $remaining = $member->books_allowed - $member->current_borrowed;
                            @endphp
                            <span class="badge bg-{{ $remaining > 0 ? 'info' : 'danger' }}">
                                {{ $remaining }} book(s) available
                            </span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Member Since:</div>
                        <div class="col-md-8">{{ $member->join_date->diffForHumans() }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Account Created:</div>
                        <div class="col-md-8">{{ $member->created_at->format('F d, Y H:i') }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Last Updated:</div>
                        <div class="col-md-8">{{ $member->updated_at->format('F d, Y H:i') }}</div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="{{ route('members.edit', $member) }}" class="btn btn-warning me-2">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        @if($member->current_borrowed == 0)
                        <form action="{{ route('members.destroy', $member) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this member?')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                        @else
                        <button class="btn btn-danger" disabled title="Cannot delete member with borrowed books">
                            <i class="fas fa-trash"></i> Delete (Has Books)
                        </button>
                        @endif
                        <a href="{{ route('members.index') }}" class="btn btn-secondary ms-2">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>

            <!-- Borrowing History (Future Feature) -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-history"></i> Borrowing History
                </div>
                <div class="card-body">
                    <p class="text-muted">Borrowing history feature will be implemented in the next phase.</p>
                    <p>Member can borrow up to {{ $member->books_allowed }} books at a time.</p>
                    <p>Currently borrowed: {{ $member->current_borrowed }} book(s)</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection