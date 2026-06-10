<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayoutRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'instructor_id',
        'amount',
        'transfer_number',
        'transfer_image',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    /* =======================
     | العلاقات
     ======================= */

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    /**
     * الأدمن الذي نفذ التحويل
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * عمليات المحفظة المرتبطة (Polymorphic)
     */
    public function walletTransactions()
    {
        return $this->morphMany(WalletTransaction::class, 'reference');
    }
}
