<?php

namespace App\Models;
use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasUuid;
use App\Models\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Grade extends Model
{
    use CrudTrait, HasUuid;
    use LogsActivity;
    use \Venturecraft\Revisionable\RevisionableTrait;

    protected $fillable = ['user_id', 'module_id', 'score', 'feedback'];
    public function student() { return $this->belongsTo(User::class, 'user_id'); }
    public function module() { return $this->belongsTo(Module::class); }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }

    public function identifiableName()
    {
        return $this->user_id;
    }
}
