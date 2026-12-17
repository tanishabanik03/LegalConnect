<?php

define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID') ?: '');
define('GOOGLE_CLIENT_SECRET', getenv('GOOGLE_CLIENT_SECRET') ?: '');
$localRedirectUri = 'http://localhost/LegalConnent/google_auth.php';

return [
    'client_id' => getenv('GOOGLE_CLIENT_ID') ?: $localClientId,

    'client_secret' => getenv('GOOGLE_CLIENT_SECRET') ?: $localClientSecret,

    'redirect_uri' => getenv('GOOGLE_REDIRECT_URI') ?: $localRedirectUri,

    'application_name' => 'LegalConnect'
];

