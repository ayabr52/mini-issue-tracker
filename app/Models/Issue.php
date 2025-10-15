<?php

namespace App\Models;

use App\Casts\DueWindowCast;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id', 'reporter_id', 'assignee_id',
        'title', 'code', 'status', 'priority', 'due_window'
    ];

    protected $casts = [
        'due_window' => DueWindowCast::class, //  هنا استخدمنا ال Casts
    ];

    // العلاقات
    public function project() {
        return $this->belongsTo(Project::class);
    }

    public function reporter() {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function assignee() {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function comments() {
        return $this->hasMany(Comment::class);
    }

    public function labels() {
        return $this->belongsToMany(Label::class);
    }




// هنا استخدمت ال Accessors and Mutators
    public function setCodeAttribute($value)
{
    $this->attributes['code'] = strtoupper($value);
}

public function getTitleAttribute($value)
{
    return ucfirst($value);
}

//  هنا استخدمت ال Scope
// المشكلات المفتوحة
public function scopeOpen($query)
{
    return $query->where('status', 'open');
}


// المشكلات ذو الأولوية العُليا
public function scopeUrgent($query)
{
    return $query->where('priority', 'high');
}


// هنا استخدمنا Scope للمشاكل المكتملة
public function scopeCompleted( $query)
{
    return $query->where('status', 'closed');
}

public function scopeOpenByProject($query, $projectId)
{
    return $query->where('status', 'open')
                 ->where('project_id', $projectId);
}



}


