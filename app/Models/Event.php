<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title', 'category_id', 'event_date',
        'quota', 'description', 'poster'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}