<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default AI Provider
    |--------------------------------------------------------------------------
    | Supported: "gemini", "openai", "local"
    */
    'provider' => env('AI_PROVIDER', 'gemini'),

    /*
    |--------------------------------------------------------------------------
    | Fallback to Local AI
    |--------------------------------------------------------------------------
    | When true, if an API call fails or an API key is missing,
    | the system automatically uses the local vector and summarization engine.
    */
    'fallback_to_local' => env('AI_FALLBACK_TO_LOCAL', true),

    /*
    |--------------------------------------------------------------------------
    | Google Gemini API Configuration
    |--------------------------------------------------------------------------
    */
    'gemini' => [
        'api_key' => env('GEMINI_API_KEY', ''),
        'model' => env('GEMINI_MODEL', 'gemini-1.5-flash'),
        'embedding_model' => env('GEMINI_EMBEDDING_MODEL', 'text-embedding-004'),
        'endpoint' => 'https://generativelanguage.googleapis.com/v1beta/models',
    ],

    /*
    |--------------------------------------------------------------------------
    | OpenAI Configuration
    |--------------------------------------------------------------------------
    */
    'openai' => [
        'api_key' => env('OPENAI_API_KEY', ''),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
        'embedding_model' => env('OPENAI_EMBEDDING_MODEL', 'text-embedding-3-small'),
        'endpoint' => 'https://api.openai.com/v1',
    ],

    /*
    |--------------------------------------------------------------------------
    | Local Vector Engine Configuration
    |--------------------------------------------------------------------------
    */
    'local' => [
        'dimension' => env('EMBEDDING_DIMENSION', 64),
    ],

    /*
    |--------------------------------------------------------------------------
    | Redis / Cache Settings for Summaries & Search
    |--------------------------------------------------------------------------
    */
    'cache_ttl_seconds' => env('AI_CACHE_TTL', 86400), // 24 hours
];
