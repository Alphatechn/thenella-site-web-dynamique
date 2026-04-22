<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = ['title_en','title_fr','description_en','description_fr','icon','order'];
}
