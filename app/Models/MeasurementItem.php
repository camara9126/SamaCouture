<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MeasurementItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'measurement_sheet_id', 'label', 'value', 'unit', 'position',
    ];

    public function sheet(): BelongsTo
    {
        return $this->belongsTo(MeasurementSheet::class, 'measurement_sheet_id');
    }
}