<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    // Kolom yang boleh diisi melalui Image::create() atau $image->update()
    protected $fillable = [
        'name',
        'description',
        'image_path',
        'features',
    ];

    // Mengubah data features dari JSON menjadi array PHP secara otomatis.
    protected function casts(): array
    {
        return [
            'features' => 'array',
        ];
    }
}
