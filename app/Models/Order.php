<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number', 'user_id', 'affiliate_id', 'product_id',
        'customer_name', 'customer_email', 'customer_phone',
        'amount', 'subtotal', 'discount', 'coupon_code',
        'transaction_id', 'payment_method', 'receipt_path', 'notes', 'admin_note',
        'status', 'verified_at', 'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2', 'subtotal' => 'decimal:2', 'discount' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public function user() { return $this->belongsTo(User::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function affiliate() { return $this->belongsTo(User::class, 'affiliate_id'); }
    public function verifier() { return $this->belongsTo(User::class, 'verified_by'); }
    public function commission() { return $this->hasOne(AffiliateCommission::class); }

    public function scopePending($q) { return $q->where('status', self::STATUS_PENDING); }
    public function scopeApproved($q) { return $q->where('status', self::STATUS_APPROVED); }
    public function isPending(): bool { return $this->status === self::STATUS_PENDING; }
    public function isApproved(): bool { return $this->status === self::STATUS_APPROVED; }

    public function approve(?int $adminId = null): void
    {
        $this->update([
            'status' => self::STATUS_APPROVED,
            'verified_at' => now(),
            'verified_by' => $adminId ?? auth()->id(),
        ]);

        foreach ($this->items as $item) {
            Product::where('id', $item->product_id)->increment('sales_count');
        }
        if ($this->product_id && $this->items->isEmpty()) {
            $this->product?->increment('sales_count');
        }

        if ($this->affiliate_id) {
            $rate = (float) (Setting::get('affiliate_commission_rate', 10));
            $amount = round($this->amount * ($rate / 100), 2);
            $commission = AffiliateCommission::firstOrCreate(
                ['order_id' => $this->id],
                [
                    'affiliate_id' => $this->affiliate_id,
                    'buyer_id' => $this->user_id,
                    'order_amount' => $this->amount,
                    'commission_rate' => $rate,
                    'commission_amount' => $amount,
                    'status' => 'approved',
                ]
            );
            if ($commission->wasRecentlyCreated) {
                User::where('id', $this->affiliate_id)->increment('affiliate_balance', $amount);
            }
        }
    }

    public function reject(?int $adminId = null, ?string $note = null): void
    {
        $data = [
            'status' => self::STATUS_REJECTED,
            'verified_at' => now(),
            'verified_by' => $adminId ?? auth()->id(),
        ];
        if ($note !== null) $data['admin_note'] = $note;
        $this->update($data);
        $this->commission()?->update(['status' => 'cancelled']);
    }

    public static function generateOrderNumber(): string
    {
        $last = static::max('id') ?? 0;
        return 'DV-' . str_pad((string)($last + 1), 4, '0', STR_PAD_LEFT);
    }
}
