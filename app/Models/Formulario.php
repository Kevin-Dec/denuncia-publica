<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formulario extends Model
{
    use HasFactory;
    protected $table = "formularios"; 
    protected $primaryKey = 'form_id';
    public $timestamps = false;
}
