<?php

case MYSQL:

    // Validate user input
    $id = $_REQUEST['id'] ?? '';

    if (filter_var($id, FILTER_VALIDATE_INT) === false || (int)$id < 1) {
        http_response_code(400);
        exit('Invalid user ID');
    }

    $id = (int)$id;

    // Define SQL query
    $query = "SELECT first_name, last_name FROM users WHERE user_id = ?";

    // Prepare statement
    $stmt = mysqli_prepare($GLOBALS["___mysqli_ston"], $query);

    if (!$stmt) {
        error_log("SQL prepare error: " . mysqli_error($GLOBALS["___mysqli_ston"]));
        http_response_code(500);
        exit('Database error');
    }

    // Bind parameter as integer
    mysqli_stmt_bind_param($stmt, "i", $id);

    // Execute statement
    if (!mysqli_stmt_execute($stmt)) {
        error_log("SQL execution error: " . mysqli_stmt_error($stmt));
        http_response_code(500);
        exit('Database error');
    }

    // Get results
    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($result)) {

        $first = htmlspecialchars($row["first_name"], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $last = htmlspecialchars($row["last_name"], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $html .= "<pre>ID: " . $id .
                 "<br />First name: " . $first .
                 "<br />Surname: " . $last . "</pre>";
    }

    mysqli_stmt_close($stmt);
    break;
