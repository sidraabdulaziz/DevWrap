<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class WithdrawRequest extends Model
{
    protected $fillable = [
        'user_id', 'amount', 'method', 'account_title', 'account_number',
        'bank_name', 'notes', 'status', 'admin_note', 'processed_at', 'processed_by',
    ];
    protected function casts(): array {
        return ['amount' => 'decimal:2', 'processed_at' => 'datetime'];
    }
    public function user() { return $this->belongsTo(User::class); }
    public function processor() { return $this->belongsTo(User::class, 'processed_by'); }
    public function isPending(): bool { return $this->status === 'pending'; }
}
