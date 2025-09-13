<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use hasfactory;
class blog extends Model
{
    protected $fillable = ['blogname','content'];
}