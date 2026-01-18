@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-plus-circle"></i> Add New Book
                    </h4>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('books.store') }}">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="book_code" class="form-label">Book Code *</label>
                                <input type="text" class="form-control @error('book_code') is-invalid @enderror" 
                                       id="book_code" name="book_code" value="{{ old('book_code') }}" required>
                                @error('book_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Unique identifier for the book</small>
                            </div>

                            <div class="col-md-6">
                                <label for="isbn" class="form-label">ISBN *</label>
                                <input type="text" class="form-control @error('isbn') is-invalid @enderror" 
                                       id="isbn" name="isbn" value="{{ old('isbn') }}" required>
                                @error('isbn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">13-digit ISBN number</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label">Title *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="author" class="form-label">Author *</label>
                            <input type="text" class="form-control @error('author') is-invalid @enderror" 
                                   id="author" name="author" value="{{ old('author') }}" required>
                            @error('author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="publisher" class="form-label">Publisher *</label>
                                <input type="text" class="form-control @error('publisher') is-invalid @enderror" 
                                       id="publisher" name="publisher" value="{{ old('publisher') }}" required>
                                @error('publisher')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="publication_year" class="form-label">Publication Year *</label>
                                <input type="number" class="form-control @error('publication_year') is-invalid @enderror" 
                                       id="publication_year" name="publication_year" 
                                       value="{{ old('publication_year', date('Y')) }}" 
                                       min="1900" max="{{ date('Y') }}" required>
                                @error('publication_year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="">Select Status</option>
                                    <option value="AVAILABLE" {{ old('status') == 'AVAILABLE' ? 'selected' : '' }}>Available</option>
                                    <option value="BORROWED" {{ old('status') == 'BORROWED' ? 'selected' : '' }}>Borrowed</option>
                                    <option value="RESERVED" {{ old('status') == 'RESERVED' ? 'selected' : '' }}>Reserved</option>
                                    <option value="UNAVAILABLE" {{ old('status') == 'UNAVAILABLE' ? 'selected' : '' }}>Unavailable</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="added_date" class="form-label">Added Date *</label>
                                <input type="date" class="form-control @error('added_date') is-invalid @enderror" 
                                       id="added_date" name="added_date" 
                                       value="{{ old('added_date', date('Y-m-d')) }}" required>
                                @error('added_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Book
                            </button>
                            <a href="{{ route('books.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Instructions Card -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-info-circle"></i> Instructions
                </div>
                <div class="card-body">
                    <p><strong>Book Code:</strong> Unique identifier (e.g., BK001, BK002)</p>
                    <p><strong>ISBN:</strong> 13-digit International Standard Book Number</p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-success">AVAILABLE</span> - Can be borrowed,
                        <span class="badge bg-warning">BORROWED</span> - Currently checked out,
                        <span class="badge bg-info">RESERVED</span> - On hold,
                        <span class="badge bg-danger">UNAVAILABLE</span> - Not for loan
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection