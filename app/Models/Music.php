<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Music extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'price',
        'artist_id',
        'album_id',
        'style_id'
    ];

    public function playlists()
{
    return $this->belongsToMany(
        Playlist::class,
        'contenir'
    );

}

public function users()
{
    return $this->belongsToMany(
        User::class,
        'acheter'
    )->withPivot('purchase_date');
}
}