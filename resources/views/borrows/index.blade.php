@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-exchange-alt"></i> Borrow Records</h1>
        @if(auth()->user()->role === 'librarian' || auth()->user()->role === 'admin')
        <a href="{{ route('borrows.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> New Borrow
        </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filter Options -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text">Filter by:</span>
                        <select class="form-select" id="statusFilter">
                            <option value="">All Records</option>
                            <option value="active">Active Borrows</option>
                            <option value="returned">Returned</option>
                            <option value="overdue">Overdue</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Borrow Records Table -->
    <div class="card">
        <div class="card-body">
            @if($borrows->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Record ID</th>
                            <th>Book</th>
                            <th>Member</th>
                            <th>Borrow Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Fine</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($borrows as $borrow)
                        @php
                            $isOverdue = !$borrow->is_returned && now()->greaterThan($borrow->due_date);
                            $daysOverdue = $isOverdue ? now()->diffInDays($borrow->due_date) : 0;
                        @endphp
                        <tr class="{{ $isOverdue ? 'table-warning' : '' }}">
                            <td><strong>#{{ $borrow->id }}</strong></td>
                            <td>
                                <strong>{{ $borrow->book->book_code }}</strong><br>
                                <small>{{ $borrow->book->title }}</small>
                            </td>
                            <td>
                                {{ $borrow->member->name }}<br>
                                <small class="text-muted">{{ $borrow->member->member_code }}</small>
                            </td>
                            <td>{{ $borrow->borrow_date->format('Y-m-d') }}</td>
                            <td>
                                <span class="{{ $isOverdue ? 'text-danger fw-bold' : '' }}">
                                    {{ $borrow->due_date->format('Y-m-d') }}
                                </span>
                                @if($isOverdue)
                                <br><small class="text-danger">{{ $daysOverdue }} day(s) overdue</small>
                                @endif
                            </td>
                            <td>
                                @if($borrow->is_returned)
                                <span class="badge bg-success">Returned</span>
                                @else
                                <span class="badge bg-warning">Borrowed</span>
                                @endif
                            </td>
                            <td>
                                @if($borrow->fine_amount > 0)
                                    @if($borrow->fine_paid)
                                    <span class="badge bg-success">${{ $borrow->fine_amount }} (Paid)</span>
                                    @else
                                    <span class="badge bg-danger">${{ $borrow->fine_amount }} (Unpaid)</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">No Fine</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <!-- VIEW DETAILS BUTTON - FIXED LINK -->
                                    <a href="{{ route('borrows.show', $borrow->id) }}" 
                                       class="btn btn-info btn-sm" 
                                       title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    @if(!$borrow->is_returned && (auth()->user()->role === 'librarian' || auth()->user()->role === 'admin'))
                                    <form action="{{ route('borrows.return', $borrow) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm" 
                                                onclick="return confirm('Mark this book as returned?')"
                                                title="Return Book">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                    @endif
                                    
                                    @if(auth()->user()->role === 'librarian' || auth()->user()->role === 'admin')
                                    <form action="{{ route('borrows.destroy', $borrow) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" 
                                                onclick="return confirm('Delete this borrow record?')"
                                                title="Delete Record">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $borrows->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-exchange-alt fa-4x text-muted mb-3"></i>
                <h4>No borrow records found</h4>
                <p class="text-muted">Create your first borrow record to get started</p>
                @if(auth()->user()->role === 'librarian' || auth()->user()->role === 'admin')
                <a href="{{ route('borrows.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create First Borrow
                </a>
                @endif
            </div>
            @endif
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h6 class="card-title">Total Records</h6>
                    <p class="card-text display-6">{{ \App\Models\BorrowRecord::count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h6 class="card-title">Active Borrows</h6>
                    <p class="card-text display-6">{{ \App\Models\BorrowRecord::where('is_returned', false)->count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h6 class="card-title">Overdue</h6>
                    <p class="card-text display-6">
                        {{ \App\Models\BorrowRecord::where('is_returned', false)
                            ->where('due_date', '<', now())
                            ->count() }}
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h6 class="card-title">Returned</h6>
                    <p class="card-text display-6">{{ \App\Models\BorrowRecord::where('is_returned', true)->count() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Simple filter functionality
    document.getElementById('statusFilter').addEventListener('change', function() {
        const filter = this.value;
        const rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            let show = true;
            
            if (filter === 'active') {
                show = row.querySelector('.badge.bg-warning') !== null;
            } else if (filter === 'returned') {
                show = row.querySelector('.badge.bg-success') !== null;
            } else if (filter === 'overdue') {
                show = row.classList.contains('table-warning');
            }
            
            row.style.display = show ? '' : 'none';
        });
    });
</script>
@endsection