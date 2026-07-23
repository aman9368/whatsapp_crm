<?php

return [
    'per_page' => 20,
    'statuses' => ['active', 'opted_out'],
    'allowed_mimetypes' => [
        'text/plain',
        'text/csv',
        'text/x-csv',
        'application/csv',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    ],
    'max_import_size_kb' => 10240, // 10MB
];
