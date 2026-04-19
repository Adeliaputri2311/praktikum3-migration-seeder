<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanDetail extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'loan_detail';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'loan_id',
        'book_id',
        'is_return',
    ];

    /**
     * Get the loan that owns the loan detail.
     */
    public function loan()
    {
        return $this->belongsTo(Loan::class, 'loan_id', 'id');
    }

    /**
     * Get the book that owns the loan detail.
     */
    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id', 'id');
    }

    /**
     * Get the return record for the loan detail.
     */
    public function returnRecord()
    {
        return $this->hasOne(ReturnRecord::class, 'loan_detail_id', 'id');
    }
}
