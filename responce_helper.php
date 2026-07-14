<?php
function send_status($success, $message, $extra = []) {
    header('Content-Type: application/json');
    $response = array_merge(['success' => $success, 'message' => $message], $extra);
    echo json_encode($response);
    exit;
}

// Helper to parse plain text or JSON
function parseAppReply($data) {
    return json_decode($data, true);
}
?>