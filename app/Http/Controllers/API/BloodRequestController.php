<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\BloodRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BloodRequestController extends Controller
{
    public function index()
    {
        return BloodRequest::with('user')->latest()->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_name'=>'required|string',
            'receiver_name'=>'required|string',
            'receiver_contact'=>'required|string',
            'blood_group'=>'required|string',
            'units'=>'required|integer',
            'emergency'=>'required|boolean',
            'notes'=>'nullable|string'
        ]);

        $req = BloodRequest::create([
            'user_id'=>Auth::id(),
            'patient_name'=>$data['patient_name'],
            'receiver_name'=>$data['receiver_name'],
            'receiver_contact'=>$data['receiver_contact'],
            'blood_group'=>$data['blood_group'],
            'units'=>$data['units'],
            'date'=>now(),
            'emergency'=>$data['emergency'],
            'notes'=>$data['notes'] ?? null,
            'status'=>'pending'
        ]);

        return response()->json($req);
    }
}