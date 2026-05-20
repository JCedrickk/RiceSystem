<?php

namespace App\Http\Controllers;

use App\Models\RiceItem;
use Illuminate\Http\Request;

class RiceItemController extends Controller
{
    public function index() {
        $items = RiceItem::all();
        return view('rice_items.index', compact('items'));
    }

    public function create() {
        return view('rice_items.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'price_per_kg' => 'required|numeric',
            'stock_quantity' => 'required|integer',
        ]);
        RiceItem::create($request->all());
        return redirect()->route('rice-items.index')->with('success', 'Rice item added successfully.');
    }

    public function edit(RiceItem $riceItem) {
        return view('rice_items.edit', compact('riceItem'));
    }

    public function update(Request $request, RiceItem $riceItem) {
        $request->validate([
            'name' => 'required',
            'price_per_kg' => 'required|numeric',
            'stock_quantity' => 'required|integer',
        ]);
        $riceItem->update($request->all());
        return redirect()->route('rice-items.index')->with('success', 'Rice item updated successfully.');
    }

    public function destroy(RiceItem $riceItem) {
        $riceItem->delete();
        return redirect()->route('rice-items.index')->with('success', 'Rice item deleted successfully.');
    }
}
