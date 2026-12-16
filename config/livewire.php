<?php

// Only the upload limit differs from Livewire's defaults: background and
// featured videos are bigger than the 12 MB Livewire allows out of the box.
// The whole block is repeated because Livewire merges its config one level deep.
return [
    'temporary_file_upload' => [
        'disk' => null,
        'rules' => ['required', 'file', 'max:' . (int) env('UPLOAD_MAX_KB', 40960)],
        'directory' => null,
        'middleware' => null,
        'preview_mimes' => [
            'png', 'gif', 'bmp', 'svg', 'wav', 'mp4',
            'mov', 'avi', 'wmv', 'mp3', 'm4a',
            'jpg', 'jpeg', 'mpga', 'webp', 'wma',
        ],
        'max_upload_time' => 5,
        'cleanup' => true,
    ],
];
