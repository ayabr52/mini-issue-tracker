<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Label extends Model
{

   protected $fillable = ['name', 'color', 'description'];



    public function issues()
{
    return $this->belongsToMany(Issue::class);
}



public function getColorAttribute($value)
{
    return strtoupper($value);
}


public function scopeNamed($query, $name)
{
    return $query->where('name', $name);
}


}
