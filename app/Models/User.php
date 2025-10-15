<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;


class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'role'];

    public function issues()
    {
        return $this->hasMany(Issue::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function assignedIssues()
{
    return $this->hasMany(Issue::class, 'assignee_id');
}

public function reportedIssues()
{
    return $this->hasMany(Issue::class, 'reporter_id');
}


}
