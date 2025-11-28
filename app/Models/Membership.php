<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'duration_days',
        'price',
        'allow_classes',
        'allow_services',
        'status',
    ];

    protected $casts = [
        'allow_classes' => 'boolean',
        'allow_services' => 'boolean',
        'status' => 'boolean',
        'price' => 'decimal:2',
    ];
}
