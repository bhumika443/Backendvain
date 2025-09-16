<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

    protected $fillable = ['title','date','description','image','organizer_id','organizer_name'];

    public function organizer() { return $this->belongsTo(User::class, 'organizer_id'); }
}