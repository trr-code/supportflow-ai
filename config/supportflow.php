<?php

return [

    'brand' => [
        'company' => env('SUPPORTFLOW_COMPANY', 'Harbor Outfitters'),
        'product' => env('SUPPORTFLOW_PRODUCT', 'Harbor Outfitters'),
        'agent_name' => env('SUPPORTFLOW_AGENT_NAME', 'Alex Rivera'),
        'agent_email' => env('SUPPORTFLOW_AGENT_EMAIL', 'alex.rivera@harborandco.example'),
    ],

    'models' => [
        'triage' => env('OPENAI_TRIAGE_MODEL', 'gpt-5.6-luna'),
        'reply' => env('OPENAI_REPLY_MODEL', 'gpt-5.6-terra'),
        'chat' => env('OPENAI_CHAT_MODEL', 'gpt-5.6-luna'),
        'invoice' => env('OPENAI_INVOICE_MODEL', 'gpt-5.6-luna'),
        'embeddings' => env('OPENAI_EMBEDDINGS_MODEL', 'text-embedding-3-small'),
    ],

    'embeddings' => [
        'dimensions' => 1536,
    ],

    'retrieval' => [
        'min_similarity' => (float) env('SUPPORTFLOW_MIN_SIMILARITY', 0.45),
        'limit' => 6,
        'candidates' => 12,
        'max_per_article' => 2,
        'high' => 0.72,
        'medium' => 0.58,
    ],

    'pricing' => [
        'as_of' => '2026-08-23',
        'source_url' => 'https://developers.openai.com/api/docs/pricing',
        'disclaimer' => 'Application estimate from configured rates. OpenAI Usage is authoritative.',
        'models' => [
            'gpt-5.6-luna' => ['input' => 0.20, 'output' => 1.20],
            'gpt-5.6-terra' => ['input' => 2.00, 'output' => 12.00],
            'gpt-5.6-sol' => ['input' => 4.00, 'output' => 20.00],
            'text-embedding-3-small' => ['input' => 0.02, 'output' => 0.0],
            'gpt-live-transcribe' => ['per_minute' => 0.017],
        ],
    ],

    'dictation' => [
        'model' => 'gpt-live-transcribe',
        'max_seconds' => 120,
        'sessions_per_hour' => 20,
    ],

    'demo' => [
        'stale_minutes' => (int) env('DEMO_STALE_MINUTES', 45),
        'max_tickets_per_session' => 30,
        'max_visitor_tickets' => 200,
        'chat_turn_cap' => 30,
    ],

    'replacement' => [
        'message_cap' => 12,
        'proposal_minutes' => 15,
    ],

    'rate_limits' => [
        'chat_store' => env('SUPPORTFLOW_CHAT_LIMITER_STORE'),
        'tickets_per_minute' => 15,
        'chat_per_minute' => 30,
        'workspace_chat_per_minute' => 30,
        'regenerate' => [
            'max_attempts' => 5,
            'decay_seconds' => 600,
        ],
    ],

    'workspaces' => [
        'lifetime_days' => 7,
        'cleanup_heartbeat_url' => env('SUPPORTFLOW_WORKSPACE_CLEANUP_HEARTBEAT_URL'),
        'max_stored_bytes' => (int) env('SUPPORTFLOW_WORKSPACE_MAX_STORED_BYTES', 2_147_483_648),
        'min_free_bytes' => (int) env('SUPPORTFLOW_WORKSPACE_MIN_FREE_BYTES', 8 * 1024 * 1024 * 1024),
        'free_space_path' => env('SUPPORTFLOW_WORKSPACE_FREE_SPACE_PATH', '/'),
        'max_file_bytes' => 8 * 1024 * 1024,
        'max_documents' => 25,
        'max_batch' => 8,
        'max_extracted_characters' => 150_000,
        'extract_seconds' => 30,
        'extract_php_binary' => env('SUPPORTFLOW_EXTRACT_PHP_BINARY', PHP_SAPI === 'cli' ? PHP_BINARY : 'php'),
        'extract_memory_bytes' => 256 * 1024 * 1024,
    ],

    'invoices' => [
        'lifetime_days' => 7,
        'max_file_bytes' => 8 * 1024 * 1024,
        'uploads_per_minute' => 30,
        'uploads_per_ip_per_minute' => 120,
    ],

    'retention' => [
        'ai_content_days' => 7,
        'orphan_upload_hours' => 24,
        'log_days' => 14,
        'log_max_bytes' => 20 * 1024 * 1024,
        'log_keep_bytes' => 10 * 1024 * 1024,
    ],

    'health' => [
        'required_queues' => ['ai', 'default'],
        'heartbeat_max_age_seconds' => 90,
        'heartbeat_ttl_seconds' => 86_400,
    ],

];
