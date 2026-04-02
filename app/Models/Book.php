<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'author', 'isbn', 'copies'];

    protected $casts = [
        'copies' => 'integer',
    ];

    public function borrows(): HasMany
    {
        return $this->hasMany(Borrow::class);
    }

    public function activeBorrows(): HasMany
    {
        return $this->hasMany(Borrow::class)->where('status', 'active');
    }
}
