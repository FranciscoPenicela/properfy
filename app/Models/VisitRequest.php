<?php

namespace App\Models;

use App\Enums\VisitRequestStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name', 'phone', 'email', 'preferred_date', 'message'])]
class VisitRequest extends Model
{
    protected $attributes = ['status' => 'new'];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
            'status' => VisitRequestStatus::class,
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}