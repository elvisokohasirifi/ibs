<?php

namespace App\Models;
use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasUuid;
use App\Models\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Module extends Model
{
    use CrudTrait, HasUuid;
    use LogsActivity;
    use \Venturecraft\Revisionable\RevisionableTrait;

    protected $fillable = ['name', 'description', 'sequence_order'];

    public function courseMaterials() { return $this->hasMany(CourseMaterial::class); }
    public function grades() { return $this->hasMany(Grade::class); }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }

    public function identifiableName()
    {
        return $this->name;
    }
}