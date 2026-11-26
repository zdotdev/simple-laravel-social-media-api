<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Models
use App\Models\User;

// Relations
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Interfaces
use App\Models\Interfaces\VerificationStatusInterface;

/**
 * @property int $id
 * @property string $status
 * @property string $remarks
 * @property string $updated_at
 */
class VerificationStatus extends Model implements VerificationStatusInterface
{
    protected $table = 'verification_status';

    protected $fillable = [
        'user_id',
        'status',
        'remarks',
        'updated_at'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}


