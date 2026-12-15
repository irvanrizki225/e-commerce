<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('pages.account', [
            'user' => $request->user(),
            'orders' => Order::with('items')
                ->where('user_id', $request->user()->id)
                ->latest()->take(10)->get(),
        ]);
    }
}
