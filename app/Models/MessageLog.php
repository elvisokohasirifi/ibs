<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasUuid;

class MessageLog extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = ['message_id', 'user_id'];
    public $timestamps = ["created_at"];
    const UPDATED_AT = null;
}
