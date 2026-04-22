<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    protected $fillable = [
        'platform','label_en','label_fr','description_en','description_fr',
        'url','icon','order',
    ];

    public function items()
    {
        return $this->hasMany(SocialLinkItem::class)->orderBy('order');
    }
}
