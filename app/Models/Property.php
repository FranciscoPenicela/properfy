<?php // Property.php

namespace App\Models;

use App\Enums\PropertyPurpose;
use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

#[Fillable([
    'district_id', 'title', 'description', 'type', 'purpose', 'price',
    'neighbourhood', 'bedrooms', 'bathrooms', 'area_m2',
])]
class Property extends Model
{
    use HasFactory, SoftDeletes;

    protected $attributes = ['status' => 'draft'];

    protected static function booted(): void
    {
        static::creating(function (Property $property) {
            $property->slug ??= Str::slug($property->title).'-'.Str::lower(Str::random(6));
        });
    }

    protected function casts(): array
    {
        return [
            'type' => PropertyType::class,
            'purpose' => PropertyPurpose::class,
            'status' => PropertyStatus::class,
            'price' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('position');
    }

    public function visitRequests(): HasMany
    {
        return $this->hasMany(VisitRequest::class);
    }
}