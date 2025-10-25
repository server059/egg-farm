<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EggProduction extends Model
{
    protected $fillable = ['line_id','date','eggs_collected','dead_chickens','note','user_id'];
    protected $dates = ['date'];

    public function line(){ return $this->belongsTo(Line::class); }
    public function user(){ return $this->belongsTo(\App\Models\User::class); }
}
