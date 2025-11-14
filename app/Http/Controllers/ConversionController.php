<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Services\ConversionService;
use Illuminate\Support\Facades\Auth;

class ConversionController extends Controller
{
    protected $converter;

    public function __construct(ConversionService $converter)
    {
        $this->converter = $converter;
    }

    public function convert(Request $request)
    {
        $request->validate([
            'from_currency' => 'required|string|in:USD,USDC',
            'to_currency' => 'required|string|in:USD,USDC',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $user = Auth::user();

        $fromWallet = Wallet::where('user_id', $user->id)
                            ->where('currency', $request->from_currency)
                            ->firstOrFail();

        $toWallet = Wallet::where('user_id', $user->id)
                          ->where('currency', $request->to_currency)
                          ->firstOrFail();

        try {
            $conversion = $this->converter->convert($fromWallet, $toWallet, $request->amount);
            return response()->json([
                'success' => true,
                'message' => 'Conversion completed successfully',
                'conversion' => $conversion
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
