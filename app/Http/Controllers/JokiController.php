<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Joki;
use Illuminate\Http\Request;

class JokiController extends Controller
{
    public function index()
    {
        $jokis = Joki::paginate(10);

        return view('jokis.index', compact('jokis'));
    }

    public function create()
    {
        $accounts = Account::all();

        return view('jokis.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|integer|exists:accounts,id',
            'joki_type' => 'required|in:Daily,Character,Weapon',
            'payment_method' => 'required|in:E-Wallet,Transfer_Bank',
        ]);
        $prices = [
            'Daily' => 7000,
            'Character' => 65000,
            'Weapon' => 50000,
        ];
        $joki = Joki::create([
            'account_id' => $validated['account_id'],
            'joki_type' => $validated['joki_type'],
            'payment_method' => $validated['payment_method'],
            'price' => $prices[$validated['joki_type']],
        ]);

        return view('payment.joki-show', [
            'transaction' => $joki,
        ]);
    }

    public function confirmJokiPayment($id)
    {
        $joki = Joki::findOrFail($id);

        if ($joki->status === 'paid') {
            return redirect()->back()->withErrors('Payment already confirmed!');
        }

        $joki->status = 'paid';
        $joki->save();

        return redirect()->route('jokis.index')->with('success', 'Payment successfully confirmed!');
    }
}
