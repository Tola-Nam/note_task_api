<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListNote extends Model
{
    use HasFactory;

    protected $table = 'list_notes';
    protected $primaryKey = 'list_id';
    public $timestamps = true;

    protected $fillable = [
        'title',
        'user_id',
        'category_id',
        'is_deleted',
    ];

    // Scope: only active (not deleted)
    public function scopeActive($query)
    {
        return $query->where('is_deleted', false);
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }
}
