<?php
namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonationController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key');
        $userDonations = Auth::check() ? Auth::user()->donations()->latest()->take(10)->get() : collect();
        return view('donation', compact('settings', 'userDonations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:10000',
            'purpose' => 'nullable|string|max:255',
            'payment_proof' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('payment_proof')) {
            $validated['payment_proof'] = $request->file('payment_proof')->store('donations', 'public');
        }
        $validated['user_id'] = Auth::id();
        Donation::create($validated);
        return redirect()->route('donation')->with('success', 'Donasi berhasil dikirim! Menunggu verifikasi.');
    }
}
