<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; 

class Lead extends Model
{
    use HasFactory; 
    protected $fillable = ['name','email','phone','status','assigned_to'];

    public function user()
    {
        return $this->belongsTo(User::class,'assigned_to');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
