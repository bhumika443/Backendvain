<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonationController extends Controller
{
    public function index()
    {
        return Donation::with('user')->latest()->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'blood_type'=>'required|string',
            'units'=>'required|integer',
            'notes'=>'nullable|string'
        ]);

        $donation = Donation::create([
            'user_id'=>Auth::id(),
            'blood_type'=>$data['blood_type'],
            'units'=>$data['units'],
            'notes'=>$data['notes'] ?? null,
            'donation_date'=>now(),
            'next_eligible'=>now()->addMonths(3),
            'status'=>'pending'
        ]);

        return response()->json($donation);
    }
}