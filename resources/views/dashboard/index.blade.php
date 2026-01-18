@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-tachometer-alt"></i> Library Dashboard
                        @auth
                        <small class="text-muted">Welcome, {{ auth()->user()->name }} ({{ auth()->user()->role }})</small>
                        @else
                        <small class="text-muted">Welcome, Guest</small>
                        @endauth
                    </h4>
                </div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <h5 class="mb-4">Library Management System</h5>
                    <p class="text-muted">Based on UML design by Iris B. Copero - WSB Dąbrowa Górnicza</p>
                    
                    <!-- Quick Stats -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card text-white bg-primary">
                                <div class="card-body">
                                    <h6 class="card-title">Total Books</h6>
                                    <p class="card-text display-6">
                                        @if(class_exists('App\Models\Book'))
                                            {{ \App\Models\Book::count() }}
                                        @else
                                            0
                                        @endif
                                    </p>
                                    <a href="{{ route('books.index') }}" class="text-white small">Manage Books →</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white bg-success">
                                <div class="card-body">
                                    <h6 class="card-title">Members</h6>
                                    <p class="card-text display-6">
                                        @if(class_exists('App\Models\Member'))
                                            {{ \App\Models\Member::count() }}
                                        @else
                                            0
                                        @endif
                                    </p>
                                    <a href="{{ route('members.index') }}" class="text-white small">Manage Members →</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white bg-warning">
                                <div class="card-body">
                                    <h6 class="card-title">Active Borrows</h6>
                                    <p class="card-text display-6">
                                        @if(class_exists('App\Models\BorrowRecord'))
                                            {{ \App\Models\BorrowRecord::where('is_returned', false)->count() }}
                                        @else
                                            0
                                        @endif
                                    </p>
                                    <a href="{{ route('borrows.index') }}" class="text-white small">View Borrows →</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white bg-danger">
                                <div class="card-body">
                                    <h6 class="card-title">Pending Fines</h6>
                                    <p class="card-text display-6">
                                        @if(class_exists('App\Models\Fine'))
                                            {{ \App\Models\Fine::where('is_paid', false)->sum('amount') }}
                                        @else
                                            0
                                        @endif
                                    </p>
                                    <a href="{{ route('fines.index') }}" class="text-white small">Manage Fines →</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions (only for authenticated users) -->
                    @auth
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <i class="fas fa-bolt"></i> Quick Actions
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        @if(auth()->user()->role === 'librarian' || auth()->user()->role === 'admin')
                                        <div class="col-md-6">
                                            <a href="{{ route('books.create') }}" class="btn btn-primary w-100 mb-2">
                                                <i class="fas fa-plus"></i> Add Book
                                            </a>
                                        </div>
                                        <div class="col-md-6">
                                            <a href="{{ route('members.create') }}" class="btn btn-success w-100 mb-2">
                                                <i class="fas fa-user-plus"></i> Add Member
                                            </a>
                                        </div>
                                        <div class="col-md-6">
                                            <a href="{{ route('borrows.create') }}" class="btn btn-warning w-100 mb-2">
                                                <i class="fas fa-exchange-alt"></i> New Borrow
                                            </a>
                                        </div>
                                        @endif
                                        <div class="col-md-6">
                                            <a href="{{ route('books.search') }}" class="btn btn-info w-100 mb-2">
                                                <i class="fas fa-search"></i> Search Books
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-secondary text-white">
                                    <i class="fas fa-info-circle"></i> System Information
                                </div>
                                <div class="card-body">
                                    <p><strong>Database:</strong> {{ config('database.connections.mysql.database') }}</p>
                                    <p><strong>System Time:</strong> {{ now()->format('Y-m-d H:i:s') }}</p>
                                    <p><strong>Laravel Version:</strong> {{ app()->version() }}</p>
                                    <p><strong>Logged in as:</strong> {{ auth()->user()->role }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- UML Features Reminder -->
                    <div class="card mt-4">
                        <div class="card-header bg-dark text-white">
                            <i class="fas fa-project-diagram"></i> UML Features Implemented
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Librarian Use Cases:</h6>
                                    <ul>
                                        <li>✓ Add Book</li>
                                        <li>✓ Register Member</li>
                                        <li>✓ Manage Borrow Records</li>
                                        <li>✓ Apply Penalty (via Fines)</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6>Member Use Cases:</h6>
                                    <ul>
                                        <li>✓ Search Book</li>
                                        <li>✓ Borrow Book (via librarian)</li>
                                        <li>✓ Return Book (via librarian)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                    <!-- Login Prompt for Guests -->
                    <div class="row">
                        <div class="col-md-8 offset-md-2">
                            <div class="card">
                                <div class="card-body text-center py-5">
                                    <i class="fas fa-lock fa-4x text-muted mb-4"></i>
                                    <h4>Authentication Required</h4>
                                    <p class="text-muted">Please login to access the library management system</p>
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                                        <i class="fas fa-sign-in-alt"></i> Login to System
                                    </a>
                                    <div class="mt-4">
                                        <p class="text-muted">Test Credentials:</p>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h6>Librarian</h6>
                                                        <p class="mb-1">Email: librarian@library.com</p>
                                                        <p class="mb-0">Password: password123</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h6>Member</h6>
                                                        <p class="mb-1">Email: member@library.com</p>
                                                        <p class="mb-0">Password: password123</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection