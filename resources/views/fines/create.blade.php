@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-gavel"></i> Issue New Fine
                    </h4>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('fines.store') }}">
                        @csrf

                        <!-- Select Borrow Record -->
                        <div class="mb-4">
                            <h5><i class="fas fa-book"></i> Select Borrow Record</h5>
                            <div class="form-group">
                                <label for="record_id" class="form-label">Overdue Borrow Records *</label>
                                <select class="form-select @error('record_id') is-invalid @enderror" 
                                        id="record_id" name="record_id" required>
                                    <option value="">Select a borrow record</option>
                                    @foreach($borrows as $borrow)
                                    @php
                                        $daysOverdue = now()->diffInDays($borrow->due_date);
                                        $suggestedFine = $daysOverdue * 10; // $10 per day
                                    @endphp
                                    <option value="{{ $borrow->id }}" 
                                            {{ old('record_id') == $borrow->id || request('record_id') == $borrow->id ? 'selected' : '' }}
                                            data-days="{{ $daysOverdue }}"
                                            data-suggested="{{ $suggestedFine }}">
                                        #{{ $borrow->id }} - {{ $borrow->book->title }} ({{ $borrow->member->name }})
                                        - {{ $daysOverdue }} day(s) overdue
                                    </option>
                                    @endforeach
                                </select>
                                @error('record_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if($borrows->isEmpty())
                                <div class="alert alert-warning mt-2">
                                    <i class="fas fa-exclamation-triangle"></i> 
                                    No overdue borrow records without fines. Fines can only be issued for overdue books.
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Fine Details -->
                        <div class="mb-4">
                            <h5><i class="fas fa-money-bill"></i> Fine Details</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="amount" class="form-label">Amount ($) *</label>
                                    <input type="number" step="0.01" min="0" max="1000"
                                           class="form-control @error('amount') is-invalid @enderror" 
                                           id="amount" name="amount" 
                                           value="{{ old('amount') }}" required>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Standard rate: $10 per day overdue</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Suggested Amount</label>
                                    <div class="alert alert-info">
                                        <p class="mb-0" id="suggestedAmount">Select a borrow record first</p>
                                        <button type="button" class="btn btn-sm btn-outline-primary mt-1" 
                                                id="useSuggested">Use Suggested Amount</button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="reason" class="form-label">Reason *</label>
                                <textarea class="form-control @error('reason') is-invalid @enderror" 
                                          id="reason" name="reason" rows="3" required>{{ old('reason') }}</textarea>
                                @error('reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Explain why the fine is being issued (e.g., "5 days overdue")</small>
                            </div>
                        </div>

                        <!-- Terms -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input @error('terms') is-invalid @enderror" 
                                       type="checkbox" id="terms" name="terms" required>
                                <label class="form-check-label" for="terms">
                                    I confirm that this fine is being issued according to library policies
                                    and the member has been notified.
                                </label>
                                @error('terms')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check"></i> Issue Fine
                            </button>
                            <a href="{{ route('fines.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Fine Policy -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-info-circle"></i> Fine Policy
                </div>
                <div class="card-body">
                    <h6>Library Fine Regulations:</h6>
                    <ol>
                        <li>Standard overdue fine: <strong>$10 per day</strong></li>
                        <li>Maximum fine per item: <strong>$1000</strong></li>
                        <li>Fines apply from the day after due date</li>
                        <li>Members with unpaid fines cannot borrow more books</li>
                        <li>Fines can be paid at the library counter during working hours</li>
                    </ol>
                    
                    <h6 class="mt-3">Issuing Guidelines:</h6>
                    <ul>
                        <li>Verify the book is actually overdue</li>
                        <li>Calculate days overdue accurately</li>
                        <li>Notify the member in writing/email</li>
                        <li>Update the member's account status if needed</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Update suggested amount when borrow record is selected
    document.getElementById('record_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const suggestedAmount = document.getElementById('suggestedAmount');
        
        if (selectedOption.value) {
            const days = selectedOption.getAttribute('data-days');
            const suggested = selectedOption.getAttribute('data-suggested');
            
            suggestedAmount.innerHTML = `
                <strong>${days} day(s) overdue</strong><br>
                Suggested fine: <strong>$${suggested}</strong> ($${days} × $10/day)
            `;
            
            // Set up "Use Suggested Amount" button
            document.getElementById('useSuggested').onclick = function() {
                document.getElementById('amount').value = suggested;
                document.getElementById('reason').value = 
                    `${days} day(s) overdue - Standard overdue fine`;
            };
        } else {
            suggestedAmount.textContent = 'Select a borrow record first';
        }
    });
    
    // Trigger change on page load if record is preselected
    document.addEventListener('DOMContentLoaded', function() {
        const recordSelect = document.getElementById('record_id');
        if (recordSelect.value) {
            recordSelect.dispatchEvent(new Event('change'));
        }
    });
</script>
@endsection