<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassType extends Model
{
    use HasFactory;

    protected $fillable = ['name','description'];

    public function classes()
    {
        return $this->hasMany(GymClass::class, 'class_type_id');
    }
}
