<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $table = 'documento';

    protected $fillable = [
        'type_document_id',
        'local',
        'numero',
        'descricao',
    ];

    public function documents()
    {
        return $this->belongsTo(TypeDocument::class);
    }
}
