<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Table name (optional, Laravel guesses "categories" automatically)
    protected $table = 'categories';

    // Primary key
    protected $primaryKey = 'category_id';

    // Enable timestamps (created_at, updated_at)
    public $timestamps = true;

    // Fields that can be mass-assigned
    protected $fillable = [
        'category_name',
        'user_id',
        'is_deleted',
    ];

    /**
     * 🔍 Local scope to get only active (non-deleted) categories.
     */
    public function scopeActive($query)
    {
        return $query->where('is_deleted', false);
    }

    /**
     * 🔗 Relationship — each category belongs to a user.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
