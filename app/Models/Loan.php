<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_npm',
        'loan_at',
        'return_at',
    ];

    /**
     * Get the user that owns the loan.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_npm', 'npm');
    }

    /**
     * Get the loan details for the loan.
     */
    public function loanDetails()
    {
        return $this->hasMany(LoanDetail::class, 'loan_id', 'id');
    }
}
