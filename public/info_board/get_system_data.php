<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Include your database connection
require_once '../../config/database.php';

function getLatestAnnouncements($pdo, $limit = 1) {
    try {
        $stmt = $pdo->prepare("
            SELECT title, content, created_at 
            FROM uap_announcements 
            WHERE is_used = 1 
            ORDER BY created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

function getUpcomingEvents($pdo, $limit = 1) {
    try {
        $stmt = $pdo->prepare("
            SELECT title, content, type, created_at 
            FROM uap_events 
            WHERE is_used = 1 
            ORDER BY created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

function getLatestCareers($pdo, $limit = 1) {
    try {
        $stmt = $pdo->prepare("
            SELECT company_name, company_type, field_industry, message, created_at 
            FROM uap_careers 
            WHERE status = 'approved' 
            ORDER BY created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

function getDocumentRequirements($pdo, $document_type = '') {
    try {
        if ($document_type) {
            $stmt = $pdo->prepare("
                SELECT title, description, category, steps 
                FROM uap_documents 
                WHERE status = 'active' 
                AND (title LIKE ? OR description LIKE ? OR category LIKE ?)
                ORDER BY title ASC
            ");
            $search_term = "%$document_type%";
            $stmt->execute([$search_term, $search_term, $search_term]);
        } else {
            $stmt = $pdo->prepare("
                SELECT title, description, category, steps 
                FROM uap_documents 
                WHERE status = 'active' 
                ORDER BY category, title ASC
            ");
            $stmt->execute();
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

try {
    $pdo = getDatabaseConnection();
    
    $response = [
        'announcements' => getLatestAnnouncements($pdo, 1),
        'events' => getUpcomingEvents($pdo, 1),
        'careers' => getLatestCareers($pdo, 1),
        'documents' => getDocumentRequirements($pdo)
    ];
    
    echo json_encode($response);
    
} catch (Exception $e) {
    echo json_encode([
        'announcements' => [],
        'events' => [],
        'careers' => [],
        'documents' => []
    ]);
}
?>