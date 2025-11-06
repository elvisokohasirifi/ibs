<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasUuid;
use Backpack\CRUD\app\Models\Traits\CrudTrait;
use App\Models\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Announcement extends Model
{
    use CrudTrait, HasUuid;
    use LogsActivity;
    use \Venturecraft\Revisionable\RevisionableTrait;

    protected $fillable = ['title', 'message', 'expiry_date'];
    protected $casts = ['expiry_date' => 'date'];

    // --- SCOPES ---
    // Helper to only get announcements that haven't expired yet
    public function scopeActive($query)
    {
        return $query->where('expiry_date', '>=', now()->today());
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }

    public function identifiableName()
    {
        return $this->title;
    }
}
