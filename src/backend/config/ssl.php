<?php

return [
    'cacert_path' => env('SSL_CACERT_PATH', 'C:\php\extras\ssl\cacert.pem'),
    'verify_peer' => env('SSL_VERIFY_PEER', true),
    'verify_peer_name' => env('SSL_VERIFY_PEER_NAME', true),
]; 