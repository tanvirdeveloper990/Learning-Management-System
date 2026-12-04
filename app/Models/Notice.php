<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Notice extends Model
{
    protected $guarded = [];

    protected $casts = [
        'notice_date' => 'date',
    ];

    public function files()
    {
        return $this->hasMany(NoticeFile::class)->orderBy('serial')->orderBy('id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 1)->orderByDesc('notice_date')->orderByDesc('id');
    }

    // কার্ডের thumbnail — প্রথম ছবি (PDF হলে null, frontend এ PDF এর প্রথম পাতা render হয়)
    public function coverImage(): ?NoticeFile
    {
        return $this->files->first(fn($f) => $f->isImage());
    }

    public function firstFile(): ?NoticeFile
    {
        return $this->files->first();
    }

    // Modal slider এর জন্য ফাইলের তালিকা
    public function slidesPayload(): array
    {
        return $this->files->map(fn($f) => [
            'type' => $f->isPdf() ? 'pdf' : ($f->isImage() ? 'image' : 'file'),
            'url'  => $f->url(),
            'name' => $f->original_name,
        ])->values()->all();
    }

    // নোটিশ মুছলে ফাইলগুলোও ডিস্ক থেকে মুছে যাবে
    protected static function booted(): void
    {
        static::deleting(function (Notice $notice) {
            foreach ($notice->files as $file) {
                Storage::disk('public')->delete($file->file_path);
            }
        });
    }
}
