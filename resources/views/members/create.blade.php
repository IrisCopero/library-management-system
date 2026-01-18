@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-user-plus"></i> Register New Member
                    </h4>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('members.store') }}">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="member_code" class="form-label">Member Code *</label>
                                <input type="text" class="form-control @error('member_code') is-invalid @enderror" 
                                       id="member_code" name="member_code" value="{{ old('member_code') }}" required>
                                @error('member_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Unique identifier (e.g., MEM001)</small>
                            </div>

                            <div class="col-md-6">
                                <label for="name" class="form-label">Full Name *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone') }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Address *</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" name="address" rows="3" required>{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="join_date" class="form-label">Join Date *</label>
                                <input type="date" class="form-control @error('join_date') is-invalid @enderror" 
                                       id="join_date" name="join_date" 
                                       value="{{ old('join_date', date('Y-m-d')) }}" required>
                                @error('join_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="">Select Status</option>
                                    <option value="ACTIVE" {{ old('status') == 'ACTIVE' ? 'selected' : '' }}>Active</option>
                                    <option value="SUSPENDED" {{ old('status') == 'SUSPENDED' ? 'selected' : '' }}>Suspended</option>
                                    <option value="INACTIVE" {{ old('status') == 'INACTIVE' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="books_allowed" class="form-label">Books Allowed *</label>
                                <input type="number" class="form-control @error('books_allowed') is-invalid @enderror" 
                                       id="books_allowed" name="books_allowed" 
                                       value="{{ old('books_allowed', 5) }}" min="1" max="10" required>
                                @error('books_allowed')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Maximum books member can borrow (1-10)</small>
                            </div>

                            <div class="col-md-6">
                                <label for="current_borrowed" class="form-label">Currently Borrowed *</label>
                                <input type="number" class="form-control @error('current_borrowed') is-invalid @enderror" 
                                       id="current_borrowed" name="current_borrowed" 
                                       value="{{ old('current_borrowed', 0) }}" min="0" required>
                                @error('current_borrowed')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Number of books currently borrowed</small>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Register Member
                            </button>
                            <a href="{{ route('members.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Instructions Card -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-info-circle"></i> Member Registration Guidelines
                </div>
                <div class="card-body">
                    <p><strong>Member Code:</strong> Unique identifier (e.g., MEM001, MEM002)</p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-success">ACTIVE</span> - Can borrow books,
                        <span class="badge bg-warning">SUSPENDED</span> - Temporarily cannot borrow,
                        <span class="badge bg-danger">INACTIVE</span> - Account deactivated
                    </p>
                    <p><strong>Books Allowed:</strong> Default is 5 books maximum per member</p>
                    <p><strong>Currently Borrowed:</strong> Set to 0 for new members</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection