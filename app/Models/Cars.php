<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Cars extends Model
{
    protected $fillable = ['placa', 'modelo', 'quilometragem', 'descricao', 'orcamento'];
    protected $hidden = ['created_at','updated_at'];
}
