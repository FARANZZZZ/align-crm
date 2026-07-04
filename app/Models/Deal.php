<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deal extends Model

{
    protected $casts = ['expected_close_date' => 'date',];
    protected $fillable = ['customer_id', 'user_id', 'title', 'value', 'stage', 'expected_close_date'];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function tasks() { return $this->morphMany(Task::class, 'taskable'); }
    public function notes() { return $this->morphMany(Note::class, 'notable'); }
}
