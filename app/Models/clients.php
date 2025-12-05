<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class clients  extends Model
{
    protected $fillable = ["name", 'phone', 'rating', 'project_id'];
    /** @use HasFactory<\Database\Factories\ClientsFactory> */
    use HasFactory;

    public function project()
    {
        return $this->belongsTo(projects::class);
    }
}
