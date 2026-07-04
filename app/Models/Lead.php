<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = ['user_id', 'name', 'email', 'phone', 'company', 'source', 'status'];

    public function tasks() { return $this->morphMany(Task::class, 'taskable'); }
    public function notes() { return $this->morphMany(Note::class, 'notable'); }
    public function customer() { return $this->hasOne(Customer::class); }
}
