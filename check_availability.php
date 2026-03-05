<?php
$conn = new mysqli('localhost', 'root', '', 'parking_management');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$slot_number = $_GET['slot_number'];

// Check if the slot is available
$query = "SELECT is_available FROM parking_slot WHERE slot_number = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $slot_number);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $availability = $row['is_available'] ? true : false;

    // Return JSON response
    echo json_encode(['available' => $availability]);
} else {
    // If slot doesn't exist, assume it's unavailable
    echo json_encode(['available' => false]);
}

$stmt->close();
$conn->close();
?>
