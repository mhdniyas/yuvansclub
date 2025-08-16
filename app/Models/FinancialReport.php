<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class FinancialReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid', 'title', 'month', 'year', 'total_income', 'total_expenses',
        'income_breakdown', 'expense_breakdown', 'notes', 'status', 'created_by'
    ];

    protected $casts = [
        'total_income' => 'decimal:2',
        'total_expenses' => 'decimal:2',
        'income_breakdown' => 'array',
        'expense_breakdown' => 'array'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->uuid = Str::uuid();
        });
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getNetBalanceAttribute()
    {
        return $this->total_income - $this->total_expenses;
    }
}