<?php

header("X-XSS-Protection: 0");

if (
    array_key_exists("name", $_GET) &&
    is_string($_GET["name"]) &&
    $_GET["name"] !== ""
) {
    // Encode output to prevent reflected XSS
    $name = htmlspecialchars(
        $_GET["name"],
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );

    // Feedback for end user
    $html .= '<pre>Hello ' . $name . '</pre>';
}

?>
