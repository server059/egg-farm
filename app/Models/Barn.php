<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barn extends Model
{
    protected $fillable = ['name'];

    public function lines() {
        return $this->hasMany(Line::class);
    }
}
