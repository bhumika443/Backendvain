<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BloodRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','patient_name','receiver_name','receiver_contact',
        'medical_report_path','blood_group','units','date','emergency',
        'notes','confirm','status','organization_id'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}