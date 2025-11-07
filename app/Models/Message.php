<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasUuid;
use Backpack\CRUD\app\Models\Traits\CrudTrait;

class Message extends Model
{
    use HasFactory, HasUuid, CrudTrait;

    protected $fillable = ['user_id', 'subject', 'body'];
    public $timestamps = ["created_at"]; // Only created_at
    const UPDATED_AT = null;

    // The Admin who sent the message
    public function sender() {
        return $this->belongsTo(User::class, 'user_id');
    }

    // The Students who received the message
    public function recipients() {
        return $this->belongsToMany(User::class, 'message_logs');
    }
}
