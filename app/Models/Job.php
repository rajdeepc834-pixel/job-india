<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $fillable = [
    'user_id',
    'title',
    'company',
    'location',
    'description'
];
public function applications()
{
    return $this->hasMany(Application::class);
}
}
