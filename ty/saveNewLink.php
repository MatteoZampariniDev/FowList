<?php
session_start();
header("Content-Type: application/json");
// Start output buffering
ob_start();

include "process.php";

// Clean the buffer and prevent any output from process.php
$obOutput = ob_get_clean();

// Return the new URL as a plain text response

    // Return the result as JSON
    echo json_encode([

        // login.php saves nothing without a login, and updates nothing when no list is chosen
        'success' => (($userID ?? "") !== "" || !(isset($_POST['save_url']) || isset($_POST['updateSelected']))) && (!isset($_POST['updateSelected']) || isset($_POST['listNameList'])),
        'query' => $linkQuery,
        'listList' => $usersListsList,
        'obOutput' => $obOutput

    ]);
    
exit();
?>