<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Room extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'type',
        'price_per_night',
        'total_rooms',
        'images',
    ];
    protected $casts = [
        'images' => 'array',
    ];
}