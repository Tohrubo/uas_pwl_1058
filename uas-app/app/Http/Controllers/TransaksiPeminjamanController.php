<?php

namespace App\Http\Controllers;

use App\Models\transaksi_peminjaman;
use App\Models\User;
use Illuminate\Http\Request;

class TransaksiPeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        $statusFilter = $request->query('status');

        $data = transaksi_peminjaman::with('user')
            ->when($user->peran === 'anggota', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($statusFilter, function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->orderBy('deadline', 'asc')
            ->get();

        return view('transaksi.form', compact('data', 'statusFilter'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $anggotaList = User::where('role', 'staff')->orderBy('name')->get();
        return view('transaksi.form', compact('anggotaList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],            
            'title' => ['required', 'string', 'max:120'],            
            'description' => ['nullable', 'string'],            
            'priority' => ['required', 'in:low,medium,high'],            
            'status' => ['required', 'in:todo,in_progress,done'],            
            'deadline' => ['nullable', 'date'],        ]);        
            
            transaksi_peminjaman::create($validated);
            
            return redirect()->route('transaksi.form')
                ->with('success', 'Peralatan dipinjam');
    }

    /**
     * Display the specified resource.
     */
    public function show(transaksi_peminjaman $transaksi_peminjaman)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(transaksi_peminjaman $transaksi_peminjaman)
    {
        $user = auth()->user();        
        if ($user->role === 'staff' && $transaksi_peminjaman->user_id !== $user->id) {            
            abort(403, 'Anda tidak berhak mengubah tugas ini.');        
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, transaksi_peminjaman $transaksi_peminjaman)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(transaksi_peminjaman $transaksi_peminjaman)
    {
        //
    }
}
