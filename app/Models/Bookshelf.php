<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bookshelf extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'bookshelfs';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',
    ];

    /**
     * Get the books for the bookshelf.
     */
    public function books()
    {
        return $this->hasMany(Book::class, 'bookshelf_id', 'id');
    }
}
