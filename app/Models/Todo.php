<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; //important for factory

class Todo extends Model
{
    use HasFactory; //important for factory
    protected $fillable = ['name', 'description'];
}
