<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StoreSelectionController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store' => ['required', 'in:'.implode(',', config('store.stores'))],
        ]);

        session()->put('store', $validated['store']);

        return back()->with('success', 'Toko dipilih: '.$validated['store']);
    }
}
