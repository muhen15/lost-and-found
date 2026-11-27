<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchItem extends Model
{
    protected $fillable = [
        'lost_item_id',
        'found_item_id',
        'similarity_score',
        'status',
    ];

    public function lostItem()
    {
        return $this->belongsTo(LostItem::class);
    }

    public function foundItem()
    {
        return $this->belongsTo(FoundItem::class);
    }
}