<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'client_id',
        'total_ht',
        'total_tva',
        'total_ttc',
        'tax_details',
        'status',
        'invoice_type',
        'cancelled_invoice_id',
        'notes',
    ];

    protected $casts = [
        'total_ht' => 'decimal:2',
        'total_tva' => 'decimal:2',
        'total_ttc' => 'decimal:2',
        'tax_details' => 'array',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function fiscalCertification(): HasOne
    {
        return $this->hasOne(FiscalCertification::class);
    }

    public function cancelledInvoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'cancelled_invoice_id');
    }

    public function isCertified(): bool
    {
        return $this->status === 'certified';
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public static function generateNumber(): string
    {
        $year = now()->format('Y');
        $month = now()->format('m');
        $last = static::whereYear('created_at', now()->year)
            ->where('invoice_type', '!=', 'credit_note')
            ->count() + 1;

        return sprintf('FAC-%s-%s-%04d', $year, $month, $last);
    }

    public static function generateCreditNoteNumber(): string
    {
        $year = now()->format('Y');
        $month = now()->format('m');
        $last = static::whereYear('created_at', now()->year)
            ->where('invoice_type', 'credit_note')
            ->count() + 1;

        return sprintf('AVO-%s-%s-%04d', $year, $month, $last);
    }
}
