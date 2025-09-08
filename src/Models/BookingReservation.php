<?php

namespace Fibook\Models;

use Fibook\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class BookingReservation extends Model
{
    protected $fillable = [
        'bookable_user_id',
        'bookable_id',
        'bookable_type',
        'from',
        'to',
        'duration',
        'status',
        'details',
    ];

    protected $casts = [
        'from' => 'datetime',
        'to' => 'datetime',
        'details' => 'array',
        'status' => ReservationStatus::class,
    ];

    public function user() : BelongsTo
    {
        return $this->belongsTo(config('fibook.user_model'), 'bookable_user_id');
    }

    public function bookable() : MorphTo
    {
        return $this->morphTo();
    }

    public function canBeConfirmed() : bool
    {
        return $this->status == ReservationStatus::Created;
    }

    public function canBeCanceled() : bool
    {
        return in_array($this->status, [ReservationStatus::Created, ReservationStatus::Paid]);
    }

    public function cancel()
    {
        $this->status = ReservationStatus::HostCanceled;
        $this->save();
    }

    public function confirm()
    {
        $this->status = ReservationStatus::Paid;
        $this->save();
    }
}
