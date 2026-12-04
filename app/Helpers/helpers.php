<?php

use App\Models\Setting;

if (!function_exists('currency')) {
    function currency()
    {
        $setting = Setting::first();

        // currency যদি থাকে → brackets এ wrap করে দেখাবে, না হলে কিছু দেখাবে না
        return $setting && !empty($setting->currency) ? $setting->currency : '';
    }
}
if (!function_exists('format_file_size')) {
    // bytes কে পড়ার মতো সাইজে দেখায় (KB / MB / GB)
    function format_file_size($bytes): string
    {
        $bytes = (int) $bytes;
        if ($bytes <= 0) return '—';

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = (int) floor(log($bytes, 1024));
        $i = min($i, count($units) - 1);

        return round($bytes / pow(1024, $i), $i >= 2 ? 2 : 0) . ' ' . $units[$i];
    }
}

if (!function_exists('file_type_icon')) {
    // ফাইলের extension দেখে Font Awesome আইকন আর রঙ দেয়
    function file_type_icon(?string $ext): array
    {
        $ext = strtolower((string) $ext);

        return match (true) {
            $ext === 'pdf'                                              => ['fa-file-pdf', '#dc2626'],
            in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg', 'jfif', 'heic']) => ['fa-file-image', '#7c3aed'],
            in_array($ext, ['doc', 'docx', 'odt', 'rtf'])               => ['fa-file-word', '#2563eb'],
            in_array($ext, ['xls', 'xlsx', 'csv', 'ods'])               => ['fa-file-excel', '#16a34a'],
            in_array($ext, ['ppt', 'pptx', 'odp'])                      => ['fa-file-powerpoint', '#ea580c'],
            in_array($ext, ['zip', 'rar', '7z'])                        => ['fa-file-zipper', '#a16207'],
            in_array($ext, ['mp4', 'mov', 'avi', 'mkv', 'webm'])        => ['fa-file-video', '#0891b2'],
            in_array($ext, ['mp3', 'wav', 'm4a', 'ogg'])                => ['fa-file-audio', '#db2777'],
            in_array($ext, ['txt', 'md'])                               => ['fa-file-lines', '#475569'],
            default                                                     => ['fa-file', '#64748b'],
        };
    }
}
