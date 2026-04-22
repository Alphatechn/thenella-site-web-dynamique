<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SocialLinkItem extends Model
{
    protected $fillable = ['social_link_id','label_en','label_fr','url','icon','order'];

    public function socialLink()
    {
        return $this->belongsTo(SocialLink::class);
    }
}
