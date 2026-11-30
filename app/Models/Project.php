<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'judul',
        'deskripsi',
        'kategori',
        'budget_min',
        'budget_max',
        'batas_lelang',
        'status',
    ];

    protected $casts = [
        'batas_lelang' => 'date',
        'budget_min' => 'integer',
        'budget_max' => 'integer',
    ];

    /**
     * Relasi: Proyek dimiliki oleh Klien (User)
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    /**
     * Relasi: Proyek memiliki banyak penawaran (bids)
     */
    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class);
    }

    /**
     * Relasi: Penawaran pemenang (is_winner = true)
     */
    public function winningBid(): HasOne
    {
        return $this->hasOne(Bid::class)->where('is_winner', true);
    }

    /**
     * Cek apakah proyek masih terbuka untuk penawaran
     */
    public function isOpen(): bool
    {
        return $this->status === 'terbuka' && $this->batas_lelang >= now()->startOfDay();
    }
}
