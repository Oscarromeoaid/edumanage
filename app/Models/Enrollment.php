<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    /** @use HasFactory<\Database\Factories\EnrollmentFactory> */
    use HasFactory;

    protected $fillable = [
        'registration_number',
        'student_id',
        'school_class_id',
        'school_year_id',
        'enrolled_at',
        'status',
        'tuition_amount',
        'scholarship_amount',
    ];

    protected function casts(): array
    {
        return [
            'enrolled_at' => 'date',
            'tuition_amount' => 'decimal:2',
            'scholarship_amount' => 'decimal:2',
        ];
    }

    protected $appends = ['net_tuition', 'amount_paid', 'balance'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function schoolYear(): BelongsTo
    {
        return $this->belongsTo(SchoolYear::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(TuitionPayment::class);
    }

    public function getNetTuitionAttribute(): float
    {
        return max((float) $this->tuition_amount - (float) $this->scholarship_amount, 0);
    }

    public function getAmountPaidAttribute(): float
    {
        return (float) $this->payments->sum('amount');
    }

    public function getBalanceAttribute(): float
    {
        return max($this->net_tuition - $this->amount_paid, 0);
    }
}
