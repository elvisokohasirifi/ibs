<?php

namespace App\Models;
use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasUuid;
use App\Models\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class CourseMaterial extends Model
{
    use CrudTrait, HasUuid;
    use LogsActivity;
    use \Venturecraft\Revisionable\RevisionableTrait;

    protected $fillable = ['module_id', 'title', 'file_path', 'description', 'user_id'];
    public function module() { return $this->belongsTo(Module::class); }
    public function user() { return $this->belongsTo(User::class); }

    protected static function boot()
    {
        parent::boot();

        // Automatically assign the current user ID when creating a new record
        static::creating(function ($model) {
            if (backpack_auth()->check()) {
                $model->user_id = backpack_auth()->user()->id;
            }
        });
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

    public function setFilePathAttribute($value)
    {
        if ($value) {
            $prefix = '/uploads/course-materials';

            // Delete the previous image if exists (for Update Operation)
            if ($this->file_path) {
                $previousImagePath = public_path($prefix) . $this->file_path;
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }

            $fileName = time() . '_' . uniqid() . '.' . $value->getClientOriginalExtension();
            $value->move(public_path($prefix), $fileName);
            $this->attributes['file_path'] = $fileName;
        }
    }
}