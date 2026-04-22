<?php
// app/Models/Biography.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Biography extends Model
{
    protected $table = 'biography';
    protected $fillable = [
        'name_en','name_fr','bio_en','bio_fr',
        'hero_title_en','hero_title_fr',
        'hero_subtitle_en','hero_subtitle_fr',
        'hero_tagline_en','hero_tagline_fr',
        'photo','hero_image',
    ];
}
