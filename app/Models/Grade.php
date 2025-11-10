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

    public function getStudentNameWithIdAttribute()
    {
        // Check if the student relationship is loaded and exists
        if ($this->student) {
            return ($this->student->student_id_number ?? 'N/A') . ' - ' . $this->student->name;
        }
        return 'N/A';
    }

    public function getFormattedScoreAttribute()
    {
        // Get the raw score value
        $score = $this->score;

        // Check if the score is a whole number
        if ($score == (int)$score) {
            return (int)$score; // Cast to integer (95.00 -> 95)
        }

        // Otherwise, cast to float (which removes trailing zeros, e.g., 95.50 -> 95.5)
        return (float)$score;
    }
}
