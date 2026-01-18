@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-book-reader"></i> Borrow a Book
                    </h4>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('borrows.store') }}">
                        @csrf

                        <!-- Book Selection -->
                        <div class="mb-4">
                            <h5><i class="fas fa-book"></i> Select Book</h5>
                            <div class="form-group">
                                <label for="book_id" class="form-label">Available Books *</label>
                                <select class="form-select @error('book_id') is-invalid @enderror" 
                                        id="book_id" name="book_id" required>
                                    <option value="">Select a book</option>
                                    @foreach($books as $book)
                                    <option value="{{ $book->id }}" 
                                            {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                        {{ $book->book_code }} - {{ $book->title }} ({{ $book->author }})
                                    </option>
                                    @endforeach
                                </select>
                                @error('book_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if($books->isEmpty())
                                <div class="alert alert-warning mt-2">
                                    <i class="fas fa-exclamation-triangle"></i> 
                                    No books available for borrowing. Add books or check book status.
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Member Selection -->
                        <div class="mb-4">
                            <h5><i class="fas fa-user"></i> Select Member</h5>
                            <div class="form-group">
                                <label for="member_id" class="form-label">Active Members *</label>
                                <select class="form-select @error('member_id') is-invalid @enderror" 
                                        id="member_id" name="member_id" required>
                                    <option value="">Select a member</option>
                                    @foreach($members as $member)
                                    @php
                                        $remaining = $member->books_allowed - $member->current_borrowed;
                                    @endphp
                                    <option value="{{ $member->id }}" 
                                            {{ old('member_id') == $member->id ? 'selected' : '' }}
                                            data-borrowed="{{ $member->current_borrowed }}"
                                            data-allowed="{{ $member->books_allowed }}"
                                            data-remaining="{{ $remaining }}">
                                        {{ $member->member_code }} - {{ $member->name }} 
                                        ({{ $member->current_borrowed }}/{{ $member->books_allowed }} books)
                                    </option>
                                    @endforeach
                                </select>
                                @error('member_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div id="memberInfo" class="mt-2" style="display: none;">
                                    <div class="alert alert-info">
                                        <p class="mb-1" id="borrowInfo"></p>
                                        <p class="mb-0" id="statusInfo"></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Due Date -->
                        <div class="mb-4">
                            <h5><i class="fas fa-calendar"></i> Set Due Date</h5>
                            <div class="form-group">
                                <label for="due_date" class="form-label">Due Date *</label>
                                <input type="date" class="form-control @error('due_date') is-invalid @enderror" 
                                       id="due_date" name="due_date" 
                                       value="{{ old('due_date', date('Y-m-d', strtotime('+14 days'))) }}" 
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                       max="{{ date('Y-m-d', strtotime('+60 days')) }}" 
                                       required>
                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">
                                    Default: 14 days from today. Maximum: 60 days.
                                </small>
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input @error('terms') is-invalid @enderror" 
                                       type="checkbox" id="terms" name="terms" required>
                                <label class="form-check-label" for="terms">
                                    I confirm that the member has received the book in good condition
                                    and agrees to return it by the due date.
                                </label>
                                @error('terms')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-check"></i> Process Borrow
                            </button>
                            <a href="{{ route('borrows.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Instructions Card -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-info-circle"></i> Borrowing Guidelines
                </div>
                <div class="card-body">
                    <h6>Librarian Checklist:</h6>
                    <ol>
                        <li>Verify member is present with valid ID</li>
                        <li>Check book condition before issuing</li>
                        <li>Confirm member borrowing limit is not exceeded</li>
                        <li>Set appropriate due date (14 days recommended)</li>
                        <li>Inform member of overdue fines: $10 per day</li>
                        <li>Record transaction in system</li>
                    </ol>
                    
                    <h6 class="mt-3">Automatic Updates:</h6>
                    <ul>
                        <li>Book status changes to "BORROWED"</li>
                        <li>Member's borrowed count increases</li>
                        <li>Due date is recorded</li>
                        <li>Overdue fines calculated automatically</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Member selection info
    document.getElementById('member_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const memberInfo = document.getElementById('memberInfo');
        const borrowInfo = document.getElementById('borrowInfo');
        const statusInfo = document.getElementById('statusInfo');
        
        if (selectedOption.value) {
            const borrowed = selectedOption.getAttribute('data-borrowed');
            const allowed = selectedOption.getAttribute('data-allowed');
            const remaining = selectedOption.getAttribute('data-remaining');
            
            borrowInfo.textContent = `Borrowed: ${borrowed} books | Allowed: ${allowed} books | Remaining: ${remaining} books`;
            
            if (remaining <= 0) {
                statusInfo.innerHTML = '<i class="fas fa-exclamation-triangle text-danger"></i> Member has reached borrowing limit!';
                document.getElementById('submitBtn').disabled = true;
            } else {
                statusInfo.innerHTML = '<i class="fas fa-check-circle text-success"></i> Member can borrow ' + remaining + ' more book(s)';
                document.getElementById('submitBtn').disabled = false;
            }
            
            memberInfo.style.display = 'block';
        } else {
            memberInfo.style.display = 'none';
            document.getElementById('submitBtn').disabled = false;
        }
    });
    
    // Trigger change on page load if member is preselected
    document.addEventListener('DOMContentLoaded', function() {
        const memberSelect = document.getElementById('member_id');
        if (memberSelect.value) {
            memberSelect.dispatchEvent(new Event('change'));
        }
    });
</script>
@endsection