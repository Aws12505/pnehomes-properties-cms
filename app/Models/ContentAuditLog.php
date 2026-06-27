<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentAuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'action', 'section', 'snapshot', 'created_at',
    ];

    protected $casts = [
        'snapshot' => 'array',
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
