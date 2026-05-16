<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MediaGallery extends Model
{
    protected $fillable = ['movie_id', 'image_url', 'sort_order'];
 
    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }
}