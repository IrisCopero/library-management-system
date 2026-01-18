@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-money-bill"></i> Fines Management</h1>
        @if(auth()->user()->role === 'librarian' || auth()->user()->role === 'admin')
        <a href="{{ route('fines.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Issue New Fine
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

    <!-- Financial Summary -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h6 class="card-title">Total Fines</h6>
                    <p class="card-text display-6">${{ number_format($totalAll, 2) }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h6 class="card-title">Unpaid</h6>
                    <p class="card-text display-6">${{ number_format($totalUnpaid, 2) }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h6 class="card-title">Paid</h6>
                    <p class="card-text display-6">${{ number_format($totalPaid, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Options -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text">Filter by:</span>
                        <select class="form-select" id="statusFilter">
                            <option value="">All Fines</option>
                            <option value="unpaid">Unpaid Only</option>
                            <option value="paid">Paid Only</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text">Search:</span>
                        <input type="text" class="form-control" id="searchInput" placeholder="Search by member name, book title, or reason...">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fines Table -->
    <div class="card">
        <div class="card-body">
            @if($fines->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover" id="finesTable">
                    <thead class="table-dark">
                        <tr>
                            <th>Fine ID</th>
                            <th>Member</th>
                            <th>Book</th>
                            <th>Reason</th>
                            <th>Amount</th>
                            <th>Issued Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fines as $fine)
                        <tr>
                            <td><strong>#{{ $fine->id }}</strong></td>
                            <td>
                                {{ $fine->borrowRecord->member->name }}<br>
                                <small class="text-muted">{{ $fine->borrowRecord->member->member_code }}</small>
                            </td>
                            <td>
                                {{ $fine->borrowRecord->book->title }}<br>
                                <small class="text-muted">{{ $fine->borrowRecord->book->book_code }}</small>
                            </td>
                            <td>{{ $fine->reason }}</td>
                            <td>
                                <span class="badge bg-{{ $fine->amount > 50 ? 'danger' : 'warning' }}">
                                    ${{ number_format($fine->amount, 2) }}
                                </span>
                            </td>
                            <td>{{ $fine->issued_date->format('Y-m-d') }}</td>
                            <td>
                                @if($fine->is_paid)
                                <span class="badge bg-success">Paid</span>
                                <small class="text-muted d-block">{{ $fine->paid_date->format('Y-m-d') }}</small>
                                @else
                                <span class="badge bg-danger">Unpaid</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <!-- View Details Button -->
                                    <a href="{{ route('fines.show', $fine->id) }}" 
                                       class="btn btn-info btn-sm" 
                                       title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    <!-- Pay Fine Button (for unpaid fines) -->
                                    @if(!$fine->is_paid && (auth()->user()->role === 'librarian' || auth()->user()->role === 'admin'))
                                    <form action="{{ route('fines.pay', $fine) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm" 
                                                onclick="return confirm('Mark this fine as paid?')"
                                                title="Mark as Paid">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    @endif
                                    
                                    <!-- Delete Button -->
                                    @if(auth()->user()->role === 'librarian' || auth()->user()->role === 'admin')
                                    <form action="{{ route('fines.destroy', $fine) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" 
                                                onclick="return confirm('Delete this fine record?')"
                                                title="Delete Fine">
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
                {{ $fines->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-money-bill fa-4x text-muted mb-3"></i>
                <h4>No fines recorded</h4>
                <p class="text-muted">All members are in good standing</p>
                @if(auth()->user()->role === 'librarian' || auth()->user()->role === 'admin')
                <a href="{{ route('fines.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Issue First Fine
                </a>
                @endif
            </div>
            @endif
        </div>
    </div>

    <!-- Overdue Books (for reference) -->
    @if(auth()->user()->role === 'librarian' || auth()->user()->role === 'admin')
    <div class="card mt-4">
        <div class="card-header bg-warning text-white">
            <i class="fas fa-clock"></i> Potential Fines (Overdue Books)
        </div>
        <div class="card-body">
            @php
                $overdueBooks = \App\Models\BorrowRecord::where('is_returned', false)
                    ->where('due_date', '<', now())
                    ->whereDoesntHave('fines')
                    ->with(['book', 'member'])
                    ->get();
            @endphp
            
            @if($overdueBooks->count() > 0)
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Member</th>
                            <th>Due Date</th>
                            <th>Days Overdue</th>
                            <th>Potential Fine</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($overdueBooks as $borrow)
                        @php
                            $daysOverdue = now()->diffInDays($borrow->due_date);
                            $potentialFine = $daysOverdue * 10; // $10 per day
                        @endphp
                        <tr>
                            <td>{{ $borrow->book->title }}</td>
                            <td>{{ $borrow->member->name }}</td>
                            <td class="text-danger">{{ $borrow->due_date->format('Y-m-d') }}</td>
                            <td><span class="badge bg-danger">{{ $daysOverdue }} days</span></td>
                            <td><span class="badge bg-warning">${{ $potentialFine }}</span></td>
                            <td>
                                <a href="{{ route('fines.create') }}?record_id={{ $borrow->id }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-gavel"></i> Issue Fine
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-muted mb-0">No overdue books without fines.</p>
            @endif
        </div>
    </div>
    @endif
</div>

<script>
    // Filter functionality
    document.getElementById('statusFilter').addEventListener('change', function() {
        const filter = this.value;
        const rows = document.querySelectorAll('#finesTable tbody tr');
        
        rows.forEach(row => {
            let show = true;
            
            if (filter === 'unpaid') {
                show = row.querySelector('.badge.bg-danger') !== null;
            } else if (filter === 'paid') {
                show = row.querySelector('.badge.bg-success') !== null;
            }
            
            row.style.display = show ? '' : 'none';
        });
    });
    
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#finesTable tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
</script>
@endsection