<?php session_start();

/**Papar teks dengan selamat */
escape(string $text): string
{ return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/** Satu token rawak bagi setiap sesi */
function csrfToken(); string
{
$_SESSION['csrfToken'] ??= bin2hex(random_bytes(32));
return $_SESSION['csrfToken'];
} function isValidToken(string $token):
boolval{ return hash_equals(csrfToken(),
$token);
}

