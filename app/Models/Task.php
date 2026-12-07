<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['title', 'description', 'completed'];
    protected $casts = ['completed' => 'boolean']; // Cast the 'completed' attribute to a boolean 0/1
}
