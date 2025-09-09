<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    protected $table = 'contact_messages';

    // Allow mass assignment for these fields
    protected $fillable = [
        'name',
        'email',
        'phone',
        'message',
        'status',       // "New" | "Replied" | "In Progress" | "Completed"
        // 'replied_at', // <-- uncomment only if column exists in DB
    ];

    // Default values for attributes
    protected $attributes = [
        'status' => 'New',
    ];

    // Cast dates properly
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        // 'replied_at' => 'datetime', // <-- uncomment only if column exists
    ];

    // Optional: handy constants to avoid typos
    public const STATUS_NEW         = 'New';
    public const STATUS_REPLIED     = 'Replied';
    public const STATUS_IN_PROGRESS = 'In Progress';
    public const STATUS_COMPLETED   = 'Completed';
}
