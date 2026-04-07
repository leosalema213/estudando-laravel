<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alimentos extends Model
{
    protected $table = 'tbl_alimentos'; //Criando tabela de alimentosd

    protected $primaryKey = "alimento_id";

    protected $fillable = ["nome_alimento", "tipo_alimento", "quantidade"];

    protected $hidden = ["created_at", "updated_at"];
    
}
