<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnRecord extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'returns';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'loan_detail_id',
        'charge',
        'amount',
    ];

    /**
     * Get the loan detail that owns the return record.
     */
    public function loanDetail()
    {
        return $this->belongsTo(LoanDetail::class, 'loan_detail_id', 'id');
    }
}
