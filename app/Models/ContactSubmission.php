<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactSubmission extends Model
{
    /** @use HasFactory<\Database\Factories\ContactSubmissionFactory> */
    use HasFactory;

    protected $fillable = [
        'type', 'first_name', 'last_name', 'email', 'phone', 'message', 'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];
}
