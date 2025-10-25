<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Line extends Model
{
    protected $fillable = ['barn_id','name','capacity'];

    public function barn(){ return $this->belongsTo(Barn::class); }
    public function productions(){ return $this->hasMany(EggProduction::class); }
}
