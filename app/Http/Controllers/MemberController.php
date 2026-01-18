<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        //$this->middleware('can:manage-members')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index()
    {
        $members = Member::orderBy('created_at', 'desc')->paginate(10);
        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_code' => 'required|unique:members|max:50',
            'name' => 'required|max:255',
            'email' => 'required|email|unique:members|max:255',
            'phone' => 'required|max:20',
            'address' => 'required',
            'join_date' => 'required|date',
            'status' => 'required|in:ACTIVE,SUSPENDED,INACTIVE',
            'books_allowed' => 'required|integer|min:1|max:10',
            'current_borrowed' => 'required|integer|min:0',
        ]);

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Member registered successfully.');
    }

    public function show(Member $member)
    {
        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'member_code' => 'required|unique:members,member_code,' . $member->id . '|max:50',
            'name' => 'required|max:255',
            'email' => 'required|email|unique:members,email,' . $member->id . '|max:255',
            'phone' => 'required|max:20',
            'address' => 'required',
            'join_date' => 'required|date',
            'status' => 'required|in:ACTIVE,SUSPENDED,INACTIVE',
            'books_allowed' => 'required|integer|min:1|max:10',
            'current_borrowed' => 'required|integer|min:0',
        ]);

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', 'Member updated successfully.');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Member deleted successfully.');
    }
}