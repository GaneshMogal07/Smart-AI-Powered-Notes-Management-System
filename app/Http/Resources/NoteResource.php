<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NoteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'category' => $this->category ?? 'General',
            'tags' => $this->tags ?? [],
            'summary' => $this->summary,
            'summary_generated_at' => $this->summary_generated_at?->toIso8601String(),
            'has_summary' => !empty($this->summary),
            'is_pinned' => (bool)$this->is_pinned,
            'color' => $this->color ?? '#ffffff',
            'has_embedding' => $this->relationLoaded('embedding') ? !is_null($this->embedding) : false,
            'embedding_model' => $this->relationLoaded('embedding') && $this->embedding ? $this->embedding->model : null,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
