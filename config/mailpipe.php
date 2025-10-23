<?php

return [
    'chunk_size' => env('MAILPIPE_CHUNK_SIZE', 500),
    'rate_per_min' => env('MAILPIPE_RATE_PER_MIN', 1000),
    'max_retries' => env('MAILPIPE_MAX_RETRIES', 3),
    'from_email' => env('MAIL_FROM_ADDRESS', 'noreply@example.test'),
];
