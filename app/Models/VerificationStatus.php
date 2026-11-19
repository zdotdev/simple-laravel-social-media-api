<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Models
use App\Models\Interfaces\ModelInterface;

// Relations
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Interfaces
use App\Models\Interfaces\VerificationStatusInterface;

class VerificationStatus extends Model implements VerificationStatusInterface
{
    protected $fillable = [
        'user_id',
        'status',
        'remarks',
        'updated_at'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(ModelInterface::class);
    }
}


