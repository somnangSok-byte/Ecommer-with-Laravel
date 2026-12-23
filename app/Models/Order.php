<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    public const STATUSES = ['pending', 'processing', 'completed', 'cancelled'];

    public const LABELS = [
        'pending'    => 'រង់ចាំ',
        'processing' => 'កំពុងដំណើរការ',
        'completed'  => 'រួចរាល់',
        'cancelled'  => 'បោះបង់',
    ];

    public const COLORS = [
        'pending'    => 'bg-yellow-100 text-yellow-800',
        'processing' => 'bg-blue-100 text-blue-800',
        'completed'  => 'bg-green-100 text-green-800',
        'cancelled'  => 'bg-red-100 text-red-800',
    ];

    // ស្ថានភាពអាចប្តូរទៅបានតែតាមលំដាប់នេះ
    public const TRANSITIONS = [
        'pending'    => ['processing', 'completed', 'cancelled'],
        'processing' => ['completed', 'cancelled'],
        'completed'  => [],
        'cancelled'  => [],
    ];

    protected $fillable = ['user_id', 'customer_name', 'phone', 'address', 'total', 'status'];

    public function user()  { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }

    public function getStatusLabelAttribute(): string
    {
        return self::LABELS[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::COLORS[$this->status] ?? 'bg-gray-100 text-gray-700';
    }

    public function canMoveTo(string $status): bool
    {
        return in_array($status, self::TRANSITIONS[$this->status] ?? [], true);
    }

    /**
     * ប្តូរស្ថានភាព (មាន lock ការពារ click ពីរដង)
     * បោះបង់ → ប្រគល់ស្តុកវិញម្តង ហើយតែម្តងគត់
     */
    public function changeStatus(string $status): bool
    {
        return DB::transaction(function () use ($status) {
            $order = static::whereKey($this->id)->lockForUpdate()->first();

            if (! $order || ! $order->canMoveTo($status)) {
                return false;
            }

            if ($status === 'cancelled') {
                foreach ($order->items()->with('product')->get() as $item) {
                    $item->product?->increment('stock', $item->quantity);
                }
            }

            $order->update(['status' => $status]);
            $this->status = $status;

            return true;
        });
    }
}