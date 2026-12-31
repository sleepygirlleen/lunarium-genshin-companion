<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Topup;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TopupController extends Controller
{
    public function index()
    {
        $topups = Topup::paginate(10);

        return view('topups.index', compact('topups'));
    }

    public function create()
    {
        $accounts = Account::all();

        return view('topups.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $prices = [
            '60_Genesis_Crystals' => 14865,
            '330_Genesis_Crystals' => 72973,
            '1090_Genesis_Crystals' => 229730,
            '2240_Genesis_Crystals' => 440541,
            '3880_Genesis_Crystals' => 734234,
            '8080_Genesis_Crystals' => 1467568,
            'Welkin_Moon' => 65000,
        ];
        $genesisPackages = array_values(array_diff(array_keys($prices), ['Welkin_Moon']));
        $packageOptions = $request->input('topup_type') === 'Welkin'
            ? ['Welkin_Moon']
            : $genesisPackages;

        $validated = $request->validate([
            'account_id' => 'required|integer|exists:accounts,id',
            'topup_type' => ['required', Rule::in(['Welkin', 'Genesis'])],
            'package' => ['required', Rule::in($packageOptions)],
            'payment_method' => ['required', Rule::in(['E-Wallet', 'Transfer_Bank'])],
        ]);

        $topup = Topup::create([
            'account_id' => $validated['account_id'],
            'topup_type' => $validated['topup_type'],
            'package' => $validated['package'],
            'payment_method' => $validated['payment_method'],
            'total_price' => $prices[$validated['package']],
        ]);

        return view('payment.topup-show', [
            'transaction' => $topup,
        ]);
    }

    public function confirmTopUpPayment($id)
    {
        $topup = Topup::findOrFail($id);

        if ($topup->status === 'paid') {
            return redirect()->back()->withErrors('Payment already confirmed!');
        }

        $topup->status = 'paid';
        $topup->save();

        return redirect()->route('topups.index')->with('success', 'Payment successfully confirmed!');
    }
}
