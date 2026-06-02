<?php
require_once __DIR__ . '/db.php';

// XSS Protection
function e($string)
{
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// Admin Authentication
function isAdminLoggedIn()
{
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

function requireAdmin()
{
    if (!isAdminLoggedIn()) {
        header("Location: admin/login.php");
        exit;
    }
}

// File upload helper
function uploadFile($file, $folder = 'uploads')
{
    $uploadDir = __DIR__ . '/../' . $folder . '/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($ext, $allowed)) {
        return ['error' => 'File type not allowed. Allowed: JPG, PNG, GIF, WEBP'];
    }

    if ($file['size'] > MAX_FILE_SIZE) {
        return ['error' => 'File size exceeds limit (2MB)'];
    }

    $newName = uniqid() . '.' . $ext;
    $destination = $uploadDir . $newName;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $newName];
    }

    return ['error' => 'Failed to upload file'];
}

// Format date
function formatDate($date, $format = 'M d, Y')
{
    if (!$date) return '';
    return date($format, strtotime($date));
}

// Truncate text
function truncate($text, $length = 100, $suffix = '...')
{
    if (!$text) return '';
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . $suffix;
}

// Programme image map (shared by index.php and search.php)
function getProgrammeImage($programmeName)
{
    $uploadDir = 'uploads/';
    $imageMap = [
        'BSc Computer Science' => 'BSc Computer Science.jpg',
        'BSc Software Engineering' => 'BSc Software Engineering.jpg',
        'BSc Artificial Intelligence' => 'BSc Artificial Intelligence.jpg',
        'BSc Cyber Security' => 'BSc Cyber Security.jpg',
        'BSc Data Science' => 'BSc Data Science.jpg',
        'MSc Machine Learning' => 'MSc Machine Learning.jpg',
        'MSc Cyber Security' => 'MSc Cyber Security.jpg',
        'MSc Data Science' => 'MSc Data Science.jpg',
        'MSc Artificial Intelligence' => 'MSc Artificial Intelligence.jpg',
        'MSc Software Engineering' => 'MSc Software Engineering.jpg',
    ];

    if (isset($imageMap[$programmeName])) {
        $imagePath = $uploadDir . $imageMap[$programmeName];
        if (file_exists($imagePath)) {
            return $imagePath;
        }
    }
    return 'https://via.placeholder.com/800x400/667eea/ffffff?text=' . urlencode($programmeName);
}

// Programme background image for detail pages
function getProgrammeBackgroundImage($programmeName)
{
    $backgroundImages = [
        'computer' => 'https://images.pexels.com/photos/577585/pexels-photo-577585.jpeg?auto=compress&cs=tinysrgb&w=1600',
        'software' => 'https://images.pexels.com/photos/1181244/pexels-photo-1181244.jpeg?auto=compress&cs=tinysrgb&w=1600',
        'cyber' => 'https://images.pexels.com/photos/5380642/pexels-photo-5380642.jpeg?auto=compress&cs=tinysrgb&w=1600',
        'data' => 'https://images.pexels.com/photos/669615/pexels-photo-669615.jpeg?auto=compress&cs=tinysrgb&w=1600',
        'ai' => 'https://images.pexels.com/photos/8386440/pexels-photo-8386440.jpeg?auto=compress&cs=tinysrgb&w=1600',
        'default' => 'https://images.pexels.com/photos/256490/pexels-photo-256490.jpeg?auto=compress&cs=tinysrgb&w=1600'
    ];

    $name = strtolower($programmeName);
    if (strpos($name, 'computer') !== false) return $backgroundImages['computer'];
    if (strpos($name, 'software') !== false) return $backgroundImages['software'];
    if (strpos($name, 'cyber') !== false || strpos($name, 'security') !== false) return $backgroundImages['cyber'];
    if (strpos($name, 'data') !== false) return $backgroundImages['data'];
    if (strpos($name, 'ai') !== false || strpos($name, 'artificial') !== false) return $backgroundImages['ai'];
    if (strpos($name, 'machine') !== false || strpos($name, 'learning') !== false) return $backgroundImages['ai'];
    return $backgroundImages['default'];
}

// Fetch published programmes with level and leader info
function fetchProgrammes($pdo, $where = '', $params = [], $orderBy = 'p.ProgrammeName')
{
    $sql = "SELECT p.*, l.LevelName, s.Name AS LeaderName 
            FROM Programmes p 
            JOIN Levels l ON p.LevelID = l.LevelID 
            LEFT JOIN Staff s ON p.ProgrammeLeaderID = s.StaffID";
    if ($where !== '') {
        $sql .= " WHERE " . $where;
    }
    $sql .= " ORDER BY " . $orderBy;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Handle image upload and optionally delete the old image
function handleImageUpload($file, $existingImage = '', $isEdit = false)
{
    $upload = uploadFile($file);
    if (isset($upload['error'])) {
        return ['error' => $upload['error']];
    }
    if ($isEdit && $existingImage && file_exists(__DIR__ . '/../uploads/' . $existingImage)) {
        unlink(__DIR__ . '/../uploads/' . $existingImage);
    }
    return ['filename' => $upload['filename']];
}

// Delete a record and its associated image file
function deleteRecordWithImage($pdo, $table, $idColumn, $id, $imageColumn = 'Image')
{
    $stmt = $pdo->prepare("SELECT `$imageColumn` FROM `$table` WHERE `$idColumn` = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();

    if ($row && !empty($row[$imageColumn]) && file_exists(__DIR__ . '/../uploads/' . $row[$imageColumn])) {
        unlink(__DIR__ . '/../uploads/' . $row[$imageColumn]);
    }

    $stmt = $pdo->prepare("DELETE FROM `$table` WHERE `$idColumn` = ?");
    $stmt->execute([$id]);
}

// Render success/error flash messages
function renderFlashMessages($success, $errors, $successMsg = 'Saved successfully! Redirecting...')
{
    $html = '';
    if ($success) {
        $html .= '<div class="success-message">' . e($successMsg) . '</div>';
    }
    if ($errors) {
        $html .= '<div class="error-messages">';
        foreach ($errors as $err) {
            $html .= '<p>' . e($err) . '</p>';
        }
        $html .= '</div>';
    }
    return $html;
}

// Map student status to CSS class
function getStatusBadgeClass($status)
{
    $map = [
        'new' => 'status-new',
        'contacted' => 'status-contacted',
        'enrolled' => 'status-enrolled',
        'unsubscribed' => 'status-unsubscribed',
    ];
    return $map[$status] ?? 'status-new';
}
