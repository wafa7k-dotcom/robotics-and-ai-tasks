<?php
header('Content-Type: application/json');
include "db.php";

$map = [
    "forward"  => "f",
    "backward" => "b",
    "left"     => "l",
    "right"    => "r",
    "stop"     => "S"
];

$button = isset($_POST['command']) ? $_POST['command'] : '';
$source = isset($_POST['source']) ? $_POST['source'] : 'button';
$voiceText = isset($_POST['voice_text']) ? $_POST['voice_text'] : null;

if (!array_key_exists($button, $map)) {
    echo json_encode(["status" => "error", "message" => "أمر غير معروف"]);
    exit;
}

if (!in_array($source, ['button', 'voice'])) {
    $source = 'button';
}

$letter = $map[$button];

$stmt = $conn->prepare("UPDATE robot_state SET command = ?, source = ?, voice_text = ? WHERE id = 1");
$stmt->bind_param("sss", $letter, $source, $voiceText);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "button" => $button,
        "stored_as" => $letter,
        "source" => $source
    ]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
