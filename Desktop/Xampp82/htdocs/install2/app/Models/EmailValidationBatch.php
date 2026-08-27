<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailValidationBatch extends Model
{
    protected $fillable = [
        'name',
        'total_emails',
        'valid_count',
        'invalid_count',
        'user_id',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function emailValidations()
    {
        return $this->hasMany(EmailValidation::class, 'batch_id');
    }
}
