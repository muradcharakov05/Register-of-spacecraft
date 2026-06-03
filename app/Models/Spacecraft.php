<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Spacecraft extends Model
{
    use HasFactory;

    // Разрешаем поля для записи
    protected $fillable = ['name', 'mission_type', 'destination'];
}