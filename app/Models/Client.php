<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'phone', 'rating', 'project_id', 'email', 'address'];
    
    protected $casts = [
        'rating' => 'integer',
        'deleted_at' => 'datetime',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function getStatusLabel(): string
    {
        return match($this->rating) {
            1, 2 => 'Low',
            3, 4, 5, 6, 7 => 'Medium',
            8, 9, 10 => 'High',
            default => 'Unknown',
        };
    }
}