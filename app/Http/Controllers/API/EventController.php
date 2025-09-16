<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index()
    {
        return Event::with('organizer')->latest()->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=>'required|string',
            'date'=>'required|date',
            'description'=>'required|string',
            'image'=>'nullable|string'
        ]);

        $event = Event::create([
            'title'=>$data['title'],
            'date'=>$data['date'],
            'description'=>$data['description'],
            'image'=>$data['image'] ?? null,
            'organizer_id'=>Auth::id(),
            'organizer_name'=>Auth::user()->name
        ]);

        return response()->json($event);
    }
}