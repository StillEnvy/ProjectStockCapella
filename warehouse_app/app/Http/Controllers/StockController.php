<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\StockMovement;
use App\Models\StokBarang;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function storeIn(Request $request, Barang $barang)
    {
        $request->validate(['quantity' => 'required|numeric']);

        // Insert stock IN movement
        StokBarang::create([
            'item_id' => $barang->id,
            'type' => 'IN',
            'quantity' => $request->quantity,
        ]);

        // Recalculate final stock
        $this->updateFinalStock($barang);

        return redirect()->route('barang.index')->with('success', 'Stock IN added');
    }


    public function storeOut(Request $request, Barang $barang)
    {
        $request->validate(['quantity' => 'required|numeric']);

        // Insert stock OUT movement
        StokBarang::create([
            'item_id'   => $barang->id,
            'type'      => 'OUT',
            'quantity'  => $request->quantity,
        ]);

        // Recalculate final stock
        $this->updateFinalStock($barang);

        return redirect()->route('barang.index')->with('success', 'Stock OUT added');
    }

    private function updateFinalStock(Barang $barang)
    {
        // Get original stock from barang table
        $initialStock = $barang->stock;

        // Total Stock IN
        $stockIn = StokBarang::where('item_id', $barang->id)
            ->where('type', 'IN')
            ->sum('quantity');

        // Total Stock OUT
        $stockOut = StokBarang::where('item_id', $barang->id)
            ->where('type', 'OUT')
            ->sum('quantity');

        // Calculate final stock
        $finalStock = $initialStock + $stockIn - $stockOut;

        // Update barang table with final stock
        $barang->stock = $finalStock;
        $barang->save();
    }

    public function history()
    {
        $history = \App\Models\StokBarang::with('barang')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('stock.history', compact('history'));
    }
}
