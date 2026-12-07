<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::orderBy('id')->paginate(5);

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'required|min:10|max:20',
            'address' => 'required|string',
        ]);

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function show(member $member)
    {
        return view('members.show', compact('member'));
    }


public function edit(member $member)
{
    return view('members.edit', compact('member'));
}
public function update(Request $request, member $member)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|min:10|max:20',
            'address' => 'required|string',
        ]);

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil diperbarui.');
    }
    public function destroy(Member $member)
{
    try {
        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil dihapus.');
    } catch (\Illuminate\Database\QueryException $e) {
        return redirect()->route('members.index')
            ->with('error', 'Anggota tidak dapat dihapus karena masih memiliki pinjaman aktif atau riwayat transaksi!');
    }
}
}