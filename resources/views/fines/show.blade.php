@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-file-invoice"></i> Fine Details
                        <span class="float-end">
                            <span class="badge bg-{{ $fine->is_paid ? 'success' : 'danger' }}">
                                {{ $fine->is_paid ? 'PAID' : 'UNPAID' }}
                            </span>
                        </span>
                    </h4>
                </div>

                <div class="card-body">
                    <!-- Fine Information -->
                    <div class="mb-4">
                        <h5><i class="fas fa-info-circle"></i> Fine Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Fine ID:</strong> #{{ $fine->id }}
                                </div>
                                <div class="mb-3">
                                    <strong>Amount:</strong> 
                                    <span class="badge bg-{{ $fine->amount > 50 ? 'danger' : 'warning' }}">
                                        ${{ number_format($fine->amount, 2) }}
                                    </span>
                                </div>
                                <div class="mb-3">
                                    <strong>Reason:</strong> {{ $fine->reason }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Status:</strong> 
                                    @if($fine->is_paid)
                                        <span class="badge bg-success">Paid</span>
                                    @else
                                        <span class="badge bg-danger">Unpaid</span>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <strong>Issued Date:</strong> {{ $fine->issued_date->format('F d, Y') }}
                                </div>
                                @if($fine->is_paid)
                                <div class="mb-3">
                                    <strong>Paid Date:</strong> {{ $fine->paid_date->format('F d, Y') }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Borrow Record Information -->
                    <div class="mb-4">
                        <h5><i class="fas fa-book"></i> Related Borrow Record</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Borrow Record:</strong> #{{ $fine->borrowRecord->id }}
                                </div>
                                <div class="mb-3">
                                    <strong>Book:</strong> {{ $fine->borrowRecord->book->title }}
                                    <br><small class="text-muted">{{ $fine->borrowRecord->book->book_code }}</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Member:</strong> {{ $fine->borrowRecord->member->name }}
                                    <br><small class="text-muted">{{ $fine->borrowRecord->member->member_code }}</small>
                                </div>
                                <div class="mb-3">
                                    <strong>Due Date:</strong> {{ $fine->borrowRecord->due_date->format('F d, Y') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="mb-4">
                        <h5><i class="fas fa-address-card"></i> Member Contact</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Email:</strong> {{ $fine->borrowRecord->member->email }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Phone:</strong> {{ $fine->borrowRecord->member->phone }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Timeline -->
                    <div class="mb-4">
                        <h5><i class="fas fa-history"></i> Timeline</h5>
                        <div class="timeline">
                            <div class="timeline-item completed">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <h6>Book Borrowed</h6>
                                    <p class="text-muted">{{ $fine->borrowRecord->borrow_date->format('F d, Y') }}</p>
                                </div>
                            </div>
                            <div class="timeline-item overdue">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <h6>Due Date</h6>
                                    <p class="text-muted">{{ $fine->borrowRecord->due_date->format('F d, Y') }}</p>
                                </div>
                            </div>
                            <div class="timeline-item current">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <h6>Fine Issued</h6>
                                    <p class="text-muted">{{ $fine->issued_date->format('F d, Y') }}</p>
                                </div>
                            </div>
                            <div class="timeline-item {{ $fine->is_paid ? 'completed' : 'upcoming' }}">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <h6>Fine {{ $fine->is_paid ? 'Paid' : 'Payment' }}</h6>
                                    @if($fine->is_paid)
                                    <p class="text-muted">{{ $fine->paid_date->format('F d, Y') }}</p>
                                    @else
                                    <p class="text-muted">Pending</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        @if(!$fine->is_paid && (auth()->user()->role === 'librarian' || auth()->user()->role === 'admin'))
                        <form action="{{ route('fines.pay', $fine) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success me-2" 
                                    onclick="return confirm('Mark this fine as paid?')">
                                <i class="fas fa-check"></i> Mark as Paid
                            </button>
                        </form>
                        @endif
                        
                        @if(auth()->user()->role === 'librarian' || auth()->user()->role === 'admin')
                        <form action="{{ route('fines.destroy', $fine) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger me-2" 
                                    onclick="return confirm('Delete this fine record?')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                        @endif
                        
                        <a href="{{ route('fines.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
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
    background-color: #007bff;
}
.timeline-item.overdue .timeline-marker {
    background-color: #dc3545;
}
.timeline-item.upcoming .timeline-marker {
    background-color: #6c757d;
}
</style>
@endsection