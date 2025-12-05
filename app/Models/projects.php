<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class projects extends Model
{
    protected $fillable = ['name','description','location'];
    /** @use HasFactory<\Database\Factories\ProjectsFactory> */
    use HasFactory;

    public function clients()
    {
        return $this->hasMany(clients::class);
    }
}
