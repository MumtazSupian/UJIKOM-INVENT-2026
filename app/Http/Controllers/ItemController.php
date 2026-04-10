<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\Lending;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ItemsExport;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::with('category')->get();
        return view('admin.items.index', compact('items'));
    }

    public function operatorIndex(Request $request)
    {
        $items = Item::with('category')->orderBy('id')->get();
        return view('operator.items.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',
            'total' => 'required|integer|min:0',
        ]);

        Item::create([
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'total' => $validated['total'],
            'repair' => 0,
            'lending' => 0,
        ]);

        return redirect()->route('admin.items.index')->with('success', 'Item added successfully!');
    }

    public function edit($id)
    {
        $item = Item::with('category')->findOrFail($id);
        $categories = Category::orderBy('name')->get();
        return view('admin.items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',
            'total' => 'required|integer|min:0',
            'new_broke_item' => 'nullable|integer|min:0',
        ]);

        $item->name = $validated['name'];
        $item->category_id = $validated['category_id'];
        $item->total = $validated['total'];

        if (!empty($validated['new_broke_item']) && $validated['new_broke_item'] > 0) {
            $item->repair = $item->repair + (int) $validated['new_broke_item'];
        }

        $item->save();

        return redirect()->route('admin.items.index')->with('success', 'Item updated successfully!');
    }

    public function lending(Request $request)
    {
        $item_id = $request->query('item_id');
        $lendings = collect();
        $item = null;

        if ($item_id) {
            $item = Item::find($item_id);
            if ($item && Schema::hasColumn('lendings', 'item_id')) {
                $lendings = Lending::where('item_id', $item_id)->get();
            }
        }

        return view('admin.items.lending', compact('item', 'lendings'));
    }

    public function export()
    {
        $items = Item::with('category')->get();
        $filename = 'items_export_' . date('Ymd_His') . '.xlsx';
        return Excel::download(new ItemsExport($items), $filename);
    }
}
