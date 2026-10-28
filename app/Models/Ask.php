<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ask extends Model
{
    protected $fillable = ['question', 'answer', 'retrieved_chunk_ids', 'confidence'];

    protected function casts(): array
    {
        return [
            'retrieved_chunk_ids' => 'array',
            'confidence' => 'float',
        ];
    }
}
