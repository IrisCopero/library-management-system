@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-info-circle"></i> Borrow Record Details
                        <span class="float-end">
                            <span class="badge bg-{{ $borrow->is_returned ? 'success' : 'warning' }}">
                                {{ $borrow->is_returned ? 'RETURNED' : 'BORROWED' }}
                            </span>
                        </span>
                    </h4>
                </div>

                <div class="card-body">
                    <!-- Record Information -->
                    <div class="mb-4">
                        <h5><i class="fas fa-file-alt"></i> Record Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Record ID:</strong> #{{ $borrow->id }}
                                </div>
                                <div class="mb-3">
                                    <strong>Transaction Type:</strong> 
                                    <span class="badge bg-info">{{ $borrow->transaction_type }}</span>
                                </div>
                                <div class="mb-3">
                                    <strong>Created:</strong> {{ $borrow->created_at->format('F d, Y H:i') }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Status:</strong> 
                                    @if($borrow->is_returned)
                                        <span class="badge bg-success">Returned</span>
                                    @else
                                        <span class="badge bg-warning">Active Borrow</span>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <strong>Last Updated:</strong> {{ $borrow->updated_at->format('F d, Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Book Information -->
                    <div class="mb-4">
                        <h5><i class="fas fa-book"></i> Book Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Book Code:</strong> 
                                    <span class="badge bg-primary">{{ $borrow->book->book_code }}</span>
                                </div>
                                <div class="mb-3">
                                    <strong>Title:</strong> {{ $borrow->book->title }}
                                </div>
                                <div class="mb-3">
                                    <strong>Author:</strong> {{ $borrow->book->author }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>ISBN:</strong> <code>{{ $borrow->book->isbn }}</code>
                                </div>
                                <div class="mb-3">
                                    <strong>Publisher:</strong> {{ $borrow->book->publisher }}
                                </div>
                                <div class="mb-3">
                                    <strong>Book Status:</strong> 
                                    <span class="badge bg-{{ $borrow->book->status == 'AVAILABLE' ? 'success' : 'warning' }}">
                                        {{ $borrow->book->status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Member Information -->
                    <div class="mb-4">
                        <h5><i class="fas fa-user"></i> Member Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Member Code:</strong> 
                                    <span class="badge bg-success">{{ $borrow->member->member_code }}</span>
                                </div>
                                <div class="mb-3">
                                    <strong>Name:</strong> {{ $borrow->member->name }}
                                </div>
                                <div class="mb-3">
                                    <strong>Email:</strong> {{ $borrow->member->email }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Phone:</strong> {{ $borrow->member->phone }}
                                </div>
                                <div class="mb-3">
                                    <strong>Member Status:</strong> 
                                    <span class="badge bg-{{ $borrow->member->status == 'ACTIVE' ? 'success' : 'warning' }}">
                                        {{ $borrow->member->status }}
                                    </span>
                                </div>
                                <div class="mb-3">
                                    <strong>Books Allowed/Borrowed:</strong> 
                                    <span class="badge bg-info">{{ $borrow->member->current_borrowed }}/{{ $borrow->member->books_allowed }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dates Information -->
                    <div class="mb-4">
                        <h5><i class="fas fa-calendar"></i> Date Information</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card {{ !$borrow->is_returned && now()->greaterThan($borrow->due_date) ? 'border-danger' : '' }}">
                                    <div class="card-body text-center">
                                        <h6 class="card-title">Borrow Date</h6>
                                        <p class="card-text display-6">{{ $borrow->borrow_date->format('M d') }}</p>
                                        <small class="text-muted">{{ $borrow->borrow_date->format('Y') }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card {{ !$borrow->is_returned && now()->greaterThan($borrow->due_date) ? 'border-danger' : 'border-warning' }}">
                                    <div class="card-body text-center">
                                        <h6 class="card-title">Due Date</h6>
                                        <p class="card-text display-6">{{ $borrow->due_date->format('M d') }}</p>
                                        <small class="text-muted">{{ $borrow->due_date->format('Y') }}</small>
                                        @if(!$borrow->is_returned && now()->greaterThan($borrow->due_date))
                                            <div class="text-danger mt-2">
                                                <i class="fas fa-exclamation-triangle"></i> 
                                                {{ now()->diffInDays($borrow->due_date) }} day(s) overdue
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card {{ $borrow->is_returned ? 'border-success' : 'border-secondary' }}">
                                    <div class="card-body text-center">
                                        <h6 class="card-title">Return Date</h6>
                                        @if($borrow->is_returned)
                                            <p class="card-text display-6">{{ $borrow->return_date->format('M d') }}</p>
                                            <small class="text-muted">{{ $borrow->return_date->format('Y') }}</small>
                                        @else
                                            <p class="card-text display-6">-</p>
                                            <small class="text-muted">Not returned yet</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Fine Information -->
                    @if($borrow->fine_amount > 0 || (!$borrow->is_returned && now()->greaterThan($borrow->due_date)))
                    <div class="mb-4">
                        <h5><i class="fas fa-money-bill"></i> Fine Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                @if($borrow->fine_amount > 0)
                                <div class="alert {{ $borrow->fine_paid ? 'alert-success' : 'alert-danger' }}">
                                    <h6>
                                        <i class="fas {{ $borrow->fine_paid ? 'fa-check-circle' : 'fa-exclamation-circle' }}"></i>
                                        Fine Amount: ${{ number_format($borrow->fine_amount, 2) }}
                                    </h6>
                                    <p class="mb-0">
                                        Status: 
                                        @if($borrow->fine_paid)
                                            <span class="badge bg-success">Paid</span>
                                        @else
                                            <span class="badge bg-danger">Unpaid</span>
                                        @endif
                                    </p>
                                    @if($borrow->is_returned)
                                        <small class="text-muted">
                                            Fine applied on return: {{ $borrow->return_date->format('F d, Y') }}
                                        </small>
                                    @endif
                                </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                @if(!$borrow->is_returned && now()->greaterThan($borrow->due_date))
                                <div class="alert alert-warning">
                                    <h6><i class="fas fa-clock"></i> Potential Fine</h6>
                                    @php
                                        $daysOverdue = now()->diffInDays($borrow->due_date);
                                        $potentialFine = $daysOverdue * 10; // $10 per day
                                    @endphp
                                    <p class="mb-0">
                                        Days overdue: {{ $daysOverdue }} day(s)<br>
                                        Potential fine: ${{ $potentialFine }}<br>
                                        <small class="text-muted">($10 per day overdue)</small>
                                    </p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        @if(!$borrow->is_returned && (auth()->user()->role === 'librarian' || auth()->user()->role === 'admin'))
                        <form action="{{ route('borrows.return', $borrow) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success me-2" 
                                    onclick="return confirm('Mark this book as returned?')">
                                <i class="fas fa-undo"></i> Return Book
                            </button>
                        </form>
                        @endif
                        
                        @if(auth()->user()->role === 'librarian' || auth()->user()->role === 'admin')
                        <form action="{{ route('borrows.destroy', $borrow) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger me-2" 
                                    onclick="return confirm('Delete this borrow record?')">
                                <i class="fas fa-trash"></i> Delete Record
                            </button>
                        </form>
                        @endif
                        
                        <a href="{{ route('borrows.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>

            <!-- Timeline Card -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-history"></i> Borrowing Timeline
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item {{ $borrow->is_returned ? 'completed' : 'current' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6>Book Borrowed</h6>
                                <p class="text-muted">{{ $borrow->borrow_date->format('F d, Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="timeline-item {{ now()->greaterThan($borrow->due_date) ? 'overdue' : ($borrow->is_returned ? 'completed' : 'current') }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6>Due Date</h6>
                                <p class="text-muted">{{ $borrow->due_date->format('F d, Y') }}</p>
                                @if(now()->greaterThan($borrow->due_date) && !$borrow->is_returned)
                                <span class="badge bg-danger">OVERDUE</span>
                                @endif
                            </div>
                        </div>
                        <div class="timeline-item {{ $borrow->is_returned ? 'completed' : 'upcoming' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6>Book Returned</h6>
                                @if($borrow->is_returned)
                                <p class="text-muted">{{ $borrow->return_date->format('F d, Y H:i') }}</p>
                                @else
                                <p class="text-muted">Pending</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}
.timeline-item {
    position: relative;
    margin-bottom: 20px;
}
.timeline-marker {
    position: absolute;
    left: -30px;
    top: 0;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background-color: #ddd;
    border: 3px solid #fff;
}
.timeline-item.completed .timeline-marker {
    background-color: #28a745;
}
.timeline-item.current .timeline-marker {
    background-color: #ffc107;
}
.timeline-item.overdue .timeline-marker {
    background-color: #dc3545;
}
.timeline-item.upcoming .timeline-marker {
    background-color: #6c757d;
}
</style>
@endsection