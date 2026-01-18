@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-book"></i> Book Details
                    </h4>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Book Code:</div>
                        <div class="col-md-8">
                            <span class="badge bg-primary">{{ $book->book_code }}</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">ISBN:</div>
                        <div class="col-md-8">
                            <code>{{ $book->isbn }}</code>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Title:</div>
                        <div class="col-md-8">{{ $book->title }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Author:</div>
                        <div class="col-md-8">{{ $book->author }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Publisher:</div>
                        <div class="col-md-8">{{ $book->publisher }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Publication Year:</div>
                        <div class="col-md-8">{{ $book->publication_year }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Status:</div>
                        <div class="col-md-8">
                            <span class="badge bg-{{ $book->status == 'AVAILABLE' ? 'success' : ($book->status == 'BORROWED' ? 'warning' : 'danger') }}">
                                {{ $book->status }}
                            </span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Added Date:</div>
                        <div class="col-md-8">{{ $book->added_date->format('F d, Y') }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Created:</div>
                        <div class="col-md-8">{{ $book->created_at->format('F d, Y H:i') }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Last Updated:</div>
                        <div class="col-md-8">{{ $book->updated_at->format('F d, Y H:i') }}</div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="{{ route('books.edit', $book) }}" class="btn btn-warning me-2">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this book?')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                        <a href="{{ route('books.index') }}" class="btn btn-secondary ms-2">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection