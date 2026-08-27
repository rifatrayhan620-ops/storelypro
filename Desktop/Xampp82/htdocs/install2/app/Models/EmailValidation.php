<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailValidation extends Model
{
    protected $fillable = [
        'email',
        'is_valid',
        'validation_type',
        'status',
        'reason',
        'batch_id',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function batch()
    {
        return $this->belongsTo(EmailValidationBatch::class, 'batch_id');
    }
}
