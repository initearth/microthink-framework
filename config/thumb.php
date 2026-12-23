<?php

declare(strict_types=1);

return [
    'source' => __DIR__ . '/../uploads',
    'cache' => __DIR__ . '/../uploads/.cache',
    'max_image_size' => 2000,
    'max_output_size' => 2000,
    'defaults' => [
        'q' => 80,
    ],
    'presets' => [
        'small' => ['w' => 120, 'h' => 120, 'fit' => 'crop'],
        'medium' => ['w' => 320, 'h' => 320, 'fit' => 'crop'],
        'large' => ['w' => 800, 'h' => 800, 'fit' => 'contain'],
    ],
];
