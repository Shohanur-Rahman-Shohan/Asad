<?php
header('Content-Type: application/json');
session_start();

require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized. Please log in."]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        echo json_encode(["status" => "error", "message" => "Invalid data provided."]);
        exit;
    }

    $userId = $_SESSION['user_id'];
    $title = $data['title'] ?? 'My Resume';
    $templateId = $data['templateId'] ?? null;
    $resumeData = json_encode($data['data']);

    try {
        $stmt = $pdo->prepare("INSERT INTO resumes (user_id, template_id, title, resume_data) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $templateId, $title, $resumeData]);
        
        $resumeId = $pdo->lastInsertId();

        echo json_encode([
            "status" => "success",
            "message" => "Resume saved successfully.",
            "resume_id" => $resumeId
        ]);
    } catch(PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>
