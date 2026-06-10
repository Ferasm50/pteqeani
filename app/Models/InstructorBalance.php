<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstructorBalance extends Model
{
    use HasFactory;

    protected $table = 'instructor_balance';

    protected $fillable = [
        'instructor_id',
        'total_earnings',
        'pending_amount',
        'available_balance',
        'withdrawn_amount',
        'last_updated',
    ];

    protected $casts = [
        'total_earnings'    => 'decimal:2',
        'pending_amount'    => 'decimal:2',
        'available_balance' => 'decimal:2',
        'withdrawn_amount'  => 'decimal:2',
        'last_updated'      => 'datetime',
    ];

    /* =======================
     | العلاقات
     ======================= */

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    public function walletTransactions()
    {
        return $this->hasManyThrough(
            WalletTransaction::class,
            Instructor::class,
            'id',            // instructors.id
            'instructor_id', // wallet_transactions.instructor_id
            'instructor_id', // instructor_balance.instructor_id
            'id'             // instructors.id
        );
    }
}
