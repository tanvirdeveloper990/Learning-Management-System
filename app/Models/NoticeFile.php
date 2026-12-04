<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class NoticeFile extends Model
{
    protected $guarded = [];

    public function notice()
    {
        return $this->belongsTo(Notice::class);
    }

    public function extension(): string
    {
        return strtolower(pathinfo($this->original_name ?: $this->file_path, PATHINFO_EXTENSION));
    }

    public function isPdf(): bool
    {
        return $this->extension() === 'pdf' || $this->mime_type === 'application/pdf';
    }

    public function isImage(): bool
    {
        return str_starts_with((string) $this->mime_type, 'image/')
            || in_array($this->extension(), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg', 'jfif']);
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }

    public function humanSize(): string
    {
        return format_file_size($this->size);
    }
}
