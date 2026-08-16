<?php
require_once 'lib/GoogleOAuth.php';

$clientId = '793405382802-amdfvn84sbjc4rjm1s4o85i9290j6ltr.apps.googleusercontent.com';
$clientSecret = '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';
$redirectUri = 'https://hamrahstock.com/HamrahAuth/google-callback.php';

$googleOAuth = new GoogleOAuth($clientId, $clientSecret, $redirectUri);
$authUrl = $googleOAuth->getAuthUrl();

header('Location: ' . $authUrl);
exit;
?>