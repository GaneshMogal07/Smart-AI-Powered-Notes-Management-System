<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NoteEmbedding extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'note_id',
        'vector',
        'dimension',
        'model',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'vector' => 'array',
        'dimension' => 'integer',
    ];

    /**
     * Relationship: The embedding belongs to a note.
     */
    public function note(): BelongsTo
    {
        return $this->belongsTo(Note::class);
    }
}
