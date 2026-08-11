<?php

return [
    'class_namespace' => 'App\\Livewire',
    'view_path' => resource_path('views/livewire'),
    'layout' => 'layouts.app',
    'lazy_loading_placeholder' => 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 800 600%22%3E%3Crect fill=%22%23f3f4f6%22 width=%22800%22 height=%22600%22/%3E%3C/svg%3E',
    'morphdom' => [
        'enabled' => true,
    ],
    'inject_assets' => true,
    'navigate' => [
        'enabled' => false,
    ],
    'pagination_theme' => 'tailwind',
];
