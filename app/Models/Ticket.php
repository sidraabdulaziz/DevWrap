<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_number', 'user_id', 'subject', 'status', 'priority', 'last_reply_at',
    ];
    protected function casts(): array {
        return ['last_reply_at' => 'datetime'];
    }
    public function user() { return $this->belongsTo(User::class); }
    public function messages() { return $this->hasMany(TicketMessage::class)->orderBy('created_at'); }
    public function latestMessage() { return $this->hasOne(TicketMessage::class)->latestOfMany(); }

    public static function generateNumber(): string {
        $n = (static::max('id') ?? 0) + 1;
        return 'TK-' . str_pad((string)$n, 5, '0', STR_PAD_LEFT);
    }
    public function isClosed(): bool { return $this->status === 'closed'; }
}
