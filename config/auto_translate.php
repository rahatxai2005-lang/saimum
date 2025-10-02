<?php

return [
    'enabled' => env('AUTO_TRANSLATE_ENABLED', false),
    'source_locale' => env('AUTO_TRANSLATE_SOURCE', 'bn'),
    'target_locales' => explode(',', env('AUTO_TRANSLATE_TARGETS', 'en')),
    'driver' => env('AUTO_TRANSLATE_DRIVER', 'stub'), // stub|openai|deepl|google (future)
    'exclude_paths' => [
        resource_path('lang/vendor'),
    ],
    'generated_comment' => '// auto-generated: do not edit directly',
];
