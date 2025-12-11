<?php
class communityModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Fetch events
    public function getEvents() {
        $stmt = $this->pdo->prepare("SELECT id, title, content, image, type FROM uap_events ORDER BY id DESC");
        $stmt->execute();
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($events as &$event) {
            if (empty($event['image'])) {
                $event['image'] = '/images/b&wucc.jpg';
            }
        }

        return $events;
    }

    // Update event
    public function updateEvent($id, $title, $content, $type, $imagePath = null) {
        if ($imagePath) {
            $stmt = $this->pdo->prepare("
                UPDATE uap_events 
                SET title = :title, content = :content, type = :type, image = :image 
                WHERE id = :id
            ");
            $stmt->execute([
                ':title' => $title,
                ':content' => $content,
                ':type' => $type,
                ':image' => $imagePath,
                ':id' => $id
            ]);
        } else {
            $stmt = $this->pdo->prepare("
                UPDATE uap_events 
                SET title = :title, content = :content, type = :type 
                WHERE id = :id
            ");
            $stmt->execute([
                ':title' => $title,
                ':content' => $content,
                ':type' => $type,
                ':id' => $id
            ]);
        }

        return $stmt->rowCount() > 0;
    }
    // Delete event
public function deleteEvent($id) {
    $stmt = $this->pdo->prepare("DELETE FROM uap_events WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->rowCount() > 0;
}
public function addEvent($title, $description, $imagePath = null) {
    $stmt = $this->pdo->prepare("
        INSERT INTO uap_events (title, content, image, type) 
        VALUES (:title, :content, :image, 'event')
    ");
    return $stmt->execute([
        ':title' => $title,
        ':content' => $description,
        ':image' => $imagePath
    ]);
}


// inside communityModel.php
public function getAnnouncements() {
    $stmt = $this->pdo->prepare("SELECT id, title, content, image, is_used, created_at FROM uap_announcements ORDER BY id DESC");
    $stmt->execute();
    $announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($announcements as &$a) {
        if (empty($a['image'])) {
            $a['image'] = '/images/b&wucc.jpg'; // fallback
        }
    }

    return $announcements;
}

public function addAnnouncement($title, $content, $imagePath = null) {
    $stmt = $this->pdo->prepare("
        INSERT INTO uap_announcements (title, content, image, is_used)
        VALUES (:title, :content, :image, 1)
    ");
    return $stmt->execute([
        ':title' => $title,
        ':content' => $content,
        ':image' => $imagePath
    ]);
}

public function updateAnnouncement($id, $title, $content, $imagePath = null) {
    if ($imagePath) {
        $stmt = $this->pdo->prepare("
            UPDATE uap_announcements
            SET title = :title, content = :content, image = :image, updated_at = NOW()
            WHERE id = :id
        ");
        $stmt->execute([
            ':title' => $title,
            ':content' => $content,
            ':image' => $imagePath,
            ':id' => $id
        ]);
    } else {
        $stmt = $this->pdo->prepare("
            UPDATE uap_announcements
            SET title = :title, content = :content, updated_at = NOW()
            WHERE id = :id
        ");
        $stmt->execute([
            ':title' => $title,
            ':content' => $content,
            ':id' => $id
        ]);
    }

    return $stmt->execute() !== false;

}

public function deleteAnnouncement($id) {
    $stmt = $this->pdo->prepare("DELETE FROM uap_announcements WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->rowCount() > 0;
}
// Fetch all job requests
public function getJobRequests() {
    $stmt = $this->pdo->prepare("SELECT * FROM uap_careers ORDER BY created_at DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Update job request status (approve/reject)
public function updateJobStatus($id, $status) {
    $stmt = $this->pdo->prepare("UPDATE uap_careers SET status = :status, updated_at = NOW() WHERE id = :id");
    return $stmt->execute([':status' => $status, ':id' => $id]);
}

// Delete approved job
public function deleteJob($id) {
    $stmt = $this->pdo->prepare("DELETE FROM uap_careers WHERE id = :id");
    return $stmt->execute([':id' => $id]);
}

// Fetch all approved alumni
public function getApprovedAlumni() {
    $stmt = $this->pdo->prepare("
        SELECT 
            id,
            CONCAT(first_name, ' ', COALESCE(middle_name, ''), ' ', last_name) as full_name,
            email,
            student_no,
            course,
            year_graduated,
            company_name,
            job_title,
            status,
            profile_picture,
            is_active
        FROM uap_users 
        WHERE status = 'approved' 
        ORDER BY last_name ASC, first_name ASC
    ");
    $stmt->execute();
    $alumni = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // ✅ Fix profile picture paths
    foreach ($alumni as &$alum) {
        if (!empty($alum['profile_picture'])) {
            // If it's the default avatar, leave it as is
            if ($alum['profile_picture'] === '/images/default_avatar.jpg') {
                // Keep the default path
            }
            // If it's a filename without path, prepend the uploads path
            elseif (strpos($alum['profile_picture'], '/') !== 0 && strpos($alum['profile_picture'], 'uploads/') !== 0) {
                $alum['profile_picture'] = '/uploads/profile_pictures/' . $alum['profile_picture'];
            }
        } else {
            // If profile_picture is empty/null, use default
            $alum['profile_picture'] = '/images/default_avatar.jpg';
        }
    }
    
    return $alumni;
}

// Get alumni details by ID
public function getAlumniById($id) {
    $stmt = $this->pdo->prepare("
        SELECT 
            id,
            first_name,
            middle_name,
            last_name,
            email,
            student_no,
            course,
            year_graduated,
            company_name,
            job_title,
            status,
            profile_picture,
            is_active,
            contact_number,
            contact_person,
            emergency_contact,
            birthdate,
            gender,
            address,
            employment_status,
            created_at,
            updated_at
        FROM uap_users 
        WHERE id = :id AND status = 'approved'
    ");
    $stmt->execute([':id' => $id]);
    $alumni = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // ✅ Fix profile picture path
    if ($alumni && !empty($alumni['profile_picture'])) {
        // If it's the default avatar, leave it as is
        if ($alumni['profile_picture'] === '/images/default_avatar.jpg') {
            // Keep the default path
        }
        // If it's a filename without path, prepend the uploads path
        elseif (strpos($alumni['profile_picture'], '/') !== 0 && strpos($alumni['profile_picture'], 'uploads/') !== 0) {
            $alumni['profile_picture'] = '/uploads/profile_pictures/' . $alumni['profile_picture'];
        }
    } elseif ($alumni) {
        // If profile_picture is empty/null, use default
        $alumni['profile_picture'] = '/images/default_avatar.jpg';
    }
    
    return $alumni;
}

}
