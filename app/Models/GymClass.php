<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GymClass extends Model
{
    use HasFactory;

    protected $table = 'classes';

    protected $fillable = [
        'class_type_id',
        'instructor_id',
        'name',
        'description',
        'capacity',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function classType()
    {
        return $this->belongsTo(ClassType::class, 'class_type_id');
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function schedules()
    {
        return $this->hasMany(ClassSchedule::class, 'class_id');
    }
}
