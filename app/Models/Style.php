<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Style extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function music()
    {
        return $this->hasMany(Music::class);
    }
}