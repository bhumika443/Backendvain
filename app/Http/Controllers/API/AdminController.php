<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Hospital;
use App\Models\Donation;
use App\Models\BloodRequest;
use App\Models\Blog;
use App\Models\Event;
use App\Models\FormConfig;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        return response()->json([
            'total_donations'=>Donation::count(),
            'upcoming_events'=>Event::where('date','>=',now())->take(5)->get(),
            'pending_requests'=>BloodRequest::where('status','pending')->count(),
            'top_hospitals'=>Hospital::withCount('user')->take(5)->get(),
            'critical_cases'=>BloodRequest::where('emergency',true)->where('status','pending')->get()
        ]);
    }

    // Users
    public function users()
    {
        return User::all();
    }

    public function updateUserRole(Request $request,$id)
    {
        $request->validate(['role'=>'required|string']);
        $user = User::findOrFail($id);
        $user->role=$request->role;
        $user->save();
        return response()->json($user);
    }

    // Donations
    public function donations()
    {
        return Donation::with('user')->get();
    }

    public function updateDonation(Request $request,$id)
    {
        $donation=Donation::findOrFail($id);
        $donation->update($request->all());
        return response()->json($donation);
    }

    // Requests
    public function requests()
    {
        return BloodRequest::with('user')->get();
    }

    public function updateRequest(Request $request,$id)
    {
        $req=BloodRequest::findOrFail($id);
        $req->update($request->all());
        return response()->json($req);
    }

    // Blogs
    public function blogs()
    {
        return Blog::with('author')->get();
    }

    public function approveBlog($id)
    {
        $blog=Blog::findOrFail($id);
        $blog->status='approved';
        $blog->save();
        return response()->json($blog);
    }

    public function rejectBlog($id)
    {
        $blog=Blog::findOrFail($id);
        $blog->status='rejected';
        $blog->save();
        return response()->json($blog);
    }

    // Events
    public function events()
    {
        return Event::with('organizer')->get();
    }

    public function approveEvent($id)
    {
        $event=Event::findOrFail($id);
        $event->status='approved';
        $event->save();
        return response()->json($event);
    }

    public function rejectEvent($id)
    {
        $event=Event::findOrFail($id);
        $event->status='rejected';
        $event->save();
        return response()->json($event);
    }

    // Forms
    public function getForm($type)
    {
        return FormConfig::where('type',$type)->first();
    }

    public function saveForm(Request $request,$type)
    {
        $request->validate(['config'=>'required|json']);
        $form=FormConfig::updateOrCreate(
            ['type'=>$type],
            ['config'=>$request->config]
        );
        return response()->json($form);
    }

    // Settings
    public function settings()
    {
        return Setting::all();
    }

    public function updateSetting(Request $request,$key)
    {
        $setting=Setting::updateOrCreate(['key'=>$key],['value'=>$request->value]);
        return response()->json($setting);
    }

    // Certificates
    public function certificate($donorId)
    {
        $donor = User::withCount('donations')->findOrFail($donorId);
        // Example: send email
        Mail::raw("Certificate for donor {$donor->name}, total donations: {$donor->donations_count}", function($msg) use ($donor){
            $msg->to($donor->email)->subject("Donation Certificate");
        });
        return response()->json(['message'=>'Certificate issued and emailed']);
    }

    // Leaderboard
    public function leaderboard()
    {
        return Donation::selectRaw('user_id, SUM(units) as total_units')
            ->groupBy('user_id')
            ->orderByDesc('total_units')
            ->with('user')
            ->take(10)
            ->get();
    }

    // Analytics
    public function analytics()
    {
        return [
            'donations_per_month'=>Donation::selectRaw('MONTH(donation_date) as month, COUNT(*) as total')
                ->groupBy('month')->get(),
            'event_participants'=>Event::withCount('organizer')->get()
        ];
    }
}