<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Music extends Model
{
    protected $fillable = [
        'title_en','title_fr','description_en','description_fr',
        'cover_image','youtube_url','spotify_url','apple_music_url',
        'year','order','is_featured',
    ];
    protected $casts = ['is_featured' => 'boolean'];
}
