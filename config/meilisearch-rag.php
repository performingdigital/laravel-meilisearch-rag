<?php

return [
    'meilisearch_host' => env('MEILISEARCH_HOST', 'http://127.0.0.1:7700'),
    'meilisearch_key' => env('MEILISEARCH_KEY'),
    'index' => env('KNOWLEDGE_MEILISEARCH_INDEX', 'knowledge_chunks'),
    'embedder' => env('KNOWLEDGE_MEILISEARCH_EMBEDDER', 'default'),
    'embedding_provider' => env('KNOWLEDGE_EMBEDDING_PROVIDER', env('AI_EMBEDDINGS_PROVIDER', 'openrouter')),
    'embedding_model' => env('KNOWLEDGE_EMBEDDING_MODEL', 'text-embedding-3-small'),
    'embedding_dimensions' => (int) env('KNOWLEDGE_EMBEDDING_DIMENSIONS', 1536),
    'chunk_size' => (int) env('KNOWLEDGE_CHUNK_SIZE', 1200),
    'chunk_overlap' => (int) env('KNOWLEDGE_CHUNK_OVERLAP', 200),
    'search_limit' => (int) env('KNOWLEDGE_SEARCH_LIMIT', 6),
];
