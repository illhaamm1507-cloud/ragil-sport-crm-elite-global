<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $orders = $user->orders()->with('items.product')->get();
        $pointTransactions = $user->pointTransactions()->take(15)->get();
        return view('profile.index', compact('user', 'orders', 'pointTransactions'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'nullable|string|max:25',
            'address' => 'nullable|string',
        ]);

        auth()->user()->update($data);
        return back()->with('success', 'Profil diperbarui.');
    }
}
