<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'product_id',
        'quantity',
        'unit_price_ht',
        'discount_percent',
        'total_ht',
        'tax_group',
        'tax_rate',
        'total_tva',
        'total_ttc',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price_ht' => 'decimal:2',
        'discount_percent' => 'decimal:2',
        'total_ht' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'total_tva' => 'decimal:2',
        'total_ttc' => 'decimal:2',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
