<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'name', 'total', 'repair', 'lending'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

     public function lendings()
    {
        return $this->hasMany(Lending::class);
    }

    public function getAvailableAttribute()
    {
        $available = (int) $this->total - (int) $this->repair - (int) $this->lending;
        return $available < 0 ? 0 : $available;
    }
}
