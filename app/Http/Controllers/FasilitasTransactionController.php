<?php

namespace App\Http\Controllers;

use App\Models\FasilitasTransaction;
use App\Models\Fasilitas;
use Illuminate\Http\Request;

class FasilitasTransactionController extends Controller
{
    public function index(Request $request)
    {
        $parentId = $request->get('parent_id');
        $transactions = FasilitasTransaction::with('fasilitas')
            ->when($parentId, fn($q) => $q->where('parent_id', $parentId))
            ->get();
        return view('fasilitas.transactions', compact('transactions'));
    }

    public function create()
    {
        $fasilitasList = Fasilitas::orderBy('name')->get();
        return view('fasilitas.transaction_create', compact('fasilitasList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'parent_id' => 'required',
            'fasilitas_id' => 'required|exists:fasilitas,id',
        ]);

        FasilitasTransaction::create([
            'parent_id' => $request->parent_id,
            'fasilitas_id' => $request->fasilitas_id,
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function show($id)
    {
        $transaction = FasilitasTransaction::with('fasilitas')->findOrFail($id);
        return view('fasilitas.transaction_show', compact('transaction'));
    }

    public function edit($id)
    {
        $transaction = FasilitasTransaction::findOrFail($id);
        $fasilitasList = Fasilitas::orderBy('name')->get();
        return view('fasilitas.transaction_edit', compact('transaction', 'fasilitasList'));
    }

    public function update(Request $request, $id)
    {
        $transaction = FasilitasTransaction::findOrFail($id);
        $request->validate(['fasilitas_id' => 'required|exists:fasilitas,id']);
        $transaction->update([
            'fasilitas_id' => $request->fasilitas_id,
            'updated_by' => auth()->id(),
        ]);
        return back()->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        FasilitasTransaction::findOrFail($id)->delete();
        return back()->with('success', 'Fasilitas berhasil dihapus.');
    }
}
