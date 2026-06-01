<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exhibition extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'date', 'museum_id'];

    protected $casts = ['date' => 'date'];

    // Each exhibition belongs to one museum
    public function museum()
    {
        return $this->belongsTo(Museum::class);
    }
}
