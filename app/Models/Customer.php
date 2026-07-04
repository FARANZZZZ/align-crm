<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['user_id', 'lead_id', 'name', 'email', 'phone', 'company'];

    public function lead() { return $this->belongsTo(Lead::class); }
    public function deals() { return $this->hasMany(Deal::class); }
    public function tasks() { return $this->morphMany(Task::class, 'taskable'); }
    public function notes() { return $this->morphMany(Note::class, 'notable'); }
}
