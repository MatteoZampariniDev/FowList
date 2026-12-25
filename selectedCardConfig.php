<?php
header("Content-Type: application/json");
function queryToItems($query, $conn, $placeholders = "") {
    $items =[];
    // Prepare and execute the second query
    if ($stmt = $conn->prepare($query)) {
        $stmt->execute();
        $result = $stmt->get_result();
        $items = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    } else {
        throw new Exception("Failed to prepare " . $query);
    }
    return $items;
}
ob_start();
$data = json_decode(file_get_contents("php://input"), true) ?? [];
$info = $data['cardInfo'] ?? $data;  // fallback to $data for backwards compat
$codes = $data['code'] ?? false;
if ($codes && !is_array($codes)) {
    $codes = [$codes];
}
$query["pd"] = $info["pd"] ?? "";


if ($codes) {
    include_once "sqlServerinfo.php";
    include "htmlFunctions.php";
    $esc = fn($v) => $conn->real_escape_string((string)$v);
    $placeholders = "'" . implode("','", array_map($esc, (array)$codes)) . "'";

    // Query for the platoonconfig table
    $cardQuery = 
            "   SELECT * 
                FROM cmdCardsText
                    LEFT JOIN cmdCardCost
                    ON cmdCardsText.Book = cmdCardCost.Book AND cmdCardsText.card = cmdCardCost.card
                WHERE code IN ({$placeholders})";

try {

    $cardItems = queryToItems($cardQuery, $conn);

    if ($cardItems && !$cardItems[0]["limited"]) {
        $cardItems[0]["totalPrice"] = $cardItems[0]["price"] * (int)($data['numbers']??1);
    }
    $html = cardConfigHTML($cardItems[0],$data['numbers']??1);

    // Return the result as JSON
    echo json_encode([
        'success' => true,
        'card' => $cardItems,
        'html' => $html
    ]);

} catch (Exception $e) {
    // Handle exceptions and errors
    error_log($e->getMessage());
    echo json_encode([
        'success' => false,
        'error' => 'Database error'
    ]);
}
        

} else {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
}