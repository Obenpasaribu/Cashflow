<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'transactions';
    protected $fillable = [
        'user_id',
        'title',
        'type',
        'notes',
        'amount',
        'currency',
        'date',
        'category',
        'receipt',
        'is_settled',
    ];

    protected $casts = [
        'date' => 'date',
        'is_settled' => 'boolean',
        'amount' => 'decimal:2',
    ];

    // Scopes untuk filter berdasarkan tipe
    public function scopeIncome($query)
    {
        return $query->where('type', 'income');
    }

    public function scopeExpense($query)
    {
        return $query->where('type', 'expense');
    }

    // Method untuk menghitung total berdasarkan tipe
    public static function totalIncome()
    {
        return static::income()->sum('amount');
    }

    public static function totalExpense()
    {
        return static::expense()->sum('amount');
    }

    public static function balance()
    {
        return static::totalIncome() - static::totalExpense();
    }

    // Accessor untuk mendapatkan deskripsi tipe dalam Bahasa Indonesia
    public function getTypeTextAttribute()
    {
        return $this->type === 'income' ? 'Pemasukan' : 'Pengeluaran';
    }
    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Backwards-compatible attribute mappings so views/components that expect
    // 'description', 'is_finished', and 'cover' still work when using Transaction.
    public function getDescriptionAttribute()
    {
        return $this->attributes['notes'] ?? null;
    }

    public function setDescriptionAttribute($value)
    {
        $this->attributes['notes'] = $value;
    }

    public function getIsFinishedAttribute()
    {
        return isset($this->attributes['is_settled']) ? (bool) $this->attributes['is_settled'] : false;
    }

    public function setIsFinishedAttribute($value)
    {
        $this->attributes['is_settled'] = $value ? 1 : 0;
    }

    public function getCoverAttribute()
    {
        return $this->attributes['receipt'] ?? null;
    }

    public function setCoverAttribute($value)
    {
        $this->attributes['receipt'] = $value;
    }
}
