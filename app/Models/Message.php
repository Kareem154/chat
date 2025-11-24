<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'message'];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Add to Message model
    public function markAsRead()
    {
        if (!$this->read_at) {
            $this->update(['read_at' => now()]);
            broadcast(new MessageRead($this));
        }
    }
}

