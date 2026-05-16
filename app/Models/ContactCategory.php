<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContactCategory extends Model
{
    public $timestamps = false;
    protected $fillable = ['name'];
 
    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class, 'category_id');
    }
}