<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Lending;
use Illuminate\Http\Request;

class LendingController extends Controller
{
    public function index()
    {
        $lendings = Lending::with(['item', 'borrower', 'returnReceiver'])->get();

        return view('pages.lending.index', compact('lendings'));
    }

    public function create()
    {
        $items = Item::all();
        return view('pages.lending.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'person_name' => 'required',
            'item_id' => 'required|array',
            'total' => 'required|array',
        ]);

        foreach ($request->item_id as $index => $itemId) {
            $qtyRequested = $request->total[$index];
            $item = Item::whereKey($itemId)->first();

            if (!$item) {
                return back()->withErrors("Item tidak ditemukan")->withInput();
            }

            $availableStock = $item->total_stock - $item->total_borrowed;

            if ($qtyRequested > $availableStock) {
                return back()->withErrors("Stok {$item->item_name} tidak mencukupi!")->withInput();
            }

            Lending::create([
                'item_id' => $itemId,
                'qty' => $qtyRequested,
                'person_name' => $request->person_name,
                'description' => $request->description,
                'date' => now(),
                'is_returned' => false,

                'borrowed_by' => auth()->id(),
            ]);

            $item->increment('total_borrowed', $qtyRequested);
        }

        return redirect()->route('lending.index')
            ->with('success', 'Data berhasil disimpan!');
    }

    public function returnItem(Request $request, $id)
    {
        $lending = Lending::findOrFail($id);

        $lending->update([
            'is_returned' => true,

            'returned_by' => auth()->id(),
        ]);

        $item = Item::find($lending->item_id);

        if ($item) {
            $item->decrement('total_borrowed', $lending->qty);
        }

        return redirect()->back()->with('success', 'Barang berhasil dikembalikan!');
    }

    public function destroy($id)
    {
        $lending = Lending::findOrFail($id);
        $lending->delete();

        return redirect()->back()->with('success', 'Data peminjaman berhasil dihapus!');
    }
}
