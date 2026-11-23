<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'judul'       => $this->judul,
            'jenis'       => $this->jenis,
            'genre'       => $this->genre,
            'tahun_rilis' => $this->tahun_rilis,
            'sinopsis'    => $this->sinopsis,
            'kolektor'    => UserResource::collection($this->whenLoaded('users')),
            'created_at'  => $this->created_at?->toDateTimeString(),
        ];
    }
}
