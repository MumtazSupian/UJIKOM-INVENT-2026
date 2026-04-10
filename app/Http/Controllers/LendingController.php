<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Lending;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LendingsExport;

class LendingController extends Controller
{
    public function index()
    {
        $lendings = Lending::with('item')->orderByDesc('id')->get();
        return view('operator.lendings.index', compact('lendings'));
    }

    public function create()
    {
        $items = Item::orderBy('name')->get();
        return view('operator.lendings.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*' => 'required|integer|exists:items,id',
            'totals' => 'required|array',
            'totals.*' => 'required|integer|min:1',
            'ket' => 'nullable|string',
        ]);

        $items = $request->input('items');
        $totals = $request->input('totals');

        // validate availability per item
        foreach ($items as $i => $itemId) {
            $qty = (int) ($totals[$i] ?? 0);
            $item = Item::find($itemId);
            if (!$item) {
                return redirect('/operator/lendings/create?error=1');
            }
            if ($qty > $item->available) {
                return redirect('/operator/lendings/create?error=1');
            }
        }

        foreach ($items as $i => $itemId) {
            $qty = (int) ($totals[$i] ?? 0);
            if ($qty <= 0) continue;
            $item = Item::find($itemId);

            $lend = Lending::create([
                'item_id' => $item->id,
                'name' => $request->input('name'),
                'ket' => $request->input('ket'),
                'total' => $qty,
                'user_id' => Auth::id(),
            ]);

            $item->lending = (int) $item->lending + $qty;
            $item->save();
        }

        return redirect('/operator/lendings?success=1');
    }

    public function returned(Request $request, $id)
    {
        $lend = Lending::findOrFail($id);
        if ($lend->returned_at) {
            return redirect('/operator/lendings');
        }

        $item = $lend->item;
        if ($item) {
            $item->lending = max(0, (int) $item->lending - (int) $lend->total);
            $item->save();
        }

        $lend->returned_at = Carbon::now();
        $lend->save();

        return redirect('/operator/lendings?returned=1');
    }

    public function destroy(Request $request, $id)
    {
        $lend = Lending::findOrFail($id);
        $item = $lend->item;
        if (!$lend->returned_at && $item) {
            $item->lending = max(0, (int) $item->lending - (int) $lend->total);
            $item->save();
        }
        $lend->delete();
        return redirect('/operator/lendings');
    }

    public function export()
    {
        return Excel::download(new LendingsExport, 'lendings.xlsx');
    }
}
