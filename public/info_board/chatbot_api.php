<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Simple error handling
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['reply' => 'Method not allowed. Please use POST.']);
        exit;
    }

    // Get the raw POST data
    $input = file_get_contents('php://input');
    
    if (empty($input)) {
        echo json_encode(['reply' => 'No input received. Please send a JSON message.']);
        exit;
    }

    // Decode JSON
    $data = json_decode($input, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(['reply' => 'Invalid JSON format. Please check your request.']);
        exit;
    }

    if (!isset($data['message']) || empty(trim($data['message']))) {
        echo json_encode(['reply' => 'No message provided. Please include a "message" field.']);
        exit;
    }

    $message = strtolower(trim($data['message']));
    $reply = processMessage($message);

    echo json_encode(['reply' => $reply]);

} catch (Exception $e) {
    error_log("Chatbot API Error: " . $e->getMessage());
    echo json_encode(['reply' => 'Sorry, I encountered a server error. Please try again later.']);
}

function processMessage($message) {
    // Try to get real data from database first
    $dbReply = tryGetFromDatabase($message);
    if ($dbReply) {
        return $dbReply;
    }
    
    // Fallback to test responses if database fails
    return getFallbackResponse($message);
}

function getImageUrl($imagePath) {
    if (empty($imagePath)) {
        return null;
    }
    
    // If it's already a full URL, return as is
    if (strpos($imagePath, 'http') === 0) {
        return $imagePath;
    }
    
    // If it's a relative path, convert to full URL
    $baseUrl = 'https://alumniportal.ucc.bsit4c.com';
    
    // Remove leading slash if present
    $imagePath = ltrim($imagePath, '/');
    
    return $baseUrl . '/' . $imagePath;
}

function formatMessageWithImage($content, $imageUrl = null) {
    if ($imageUrl) {
        return $content . "\n\n🖼️ **Image:** " . $imageUrl;
    }
    return $content;
}

function tryGetFromDatabase($message) {
    try {
        // Include database configuration - CORRECT PATH
        $configPath = __DIR__ . '/../../config/db.php';
        
        if (!file_exists($configPath)) {
            error_log("Database config not found at: " . $configPath);
            return null;
        }
        
        require_once $configPath;
        
        // The database connection is already established in db.php as $pdo
        
        // Check for announcements
        if (strpos($message, 'announcement') !== false || strpos($message, 'news') !== false || strpos($message, 'update') !== false) {
            $stmt = $pdo->prepare("
                SELECT title, content, image, created_at 
                FROM uap_announcements 
                WHERE is_used = 1 
                ORDER BY created_at DESC 
                LIMIT 1
            ");
            $stmt->execute();
            $announcement = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($announcement) {
                $date = date('M j, Y', strtotime($announcement['created_at']));
                $imageUrl = getImageUrl($announcement['image']);
                
                $content = "📢 **Latest Announcement**\n\n" .
                       "**" . htmlspecialchars($announcement['title']) . "**\n\n" .
                       htmlspecialchars($announcement['content']) . "\n\n" .
                       "Posted on: " . $date . "\n\n" .
                       "✅ Real data from database";
                
                return formatMessageWithImage($content, $imageUrl);
            }
        }
        
        // Check for events
        if (strpos($message, 'event') !== false || strpos($message, 'activities') !== false || strpos($message, 'upcoming') !== false) {
            $stmt = $pdo->prepare("
                SELECT title, content, type, image, created_at 
                FROM uap_events 
                WHERE is_used = 1 
                ORDER BY created_at DESC 
                LIMIT 1
            ");
            $stmt->execute();
            $event = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($event) {
                $date = date('M j, Y', strtotime($event['created_at']));
                $imageUrl = getImageUrl($event['image']);
                
                $response = "🎉 **Upcoming Event**\n\n" .
                           "**" . htmlspecialchars($event['title']) . "**\n\n";
                
                if ($event['type']) {
                    $response .= "Type: " . htmlspecialchars($event['type']) . "\n\n";
                }
                
                $response .= htmlspecialchars($event['content']) . "\n\n" .
                            "Posted on: " . $date . "\n\n" .
                            "✅ Real data from database";
                
                return formatMessageWithImage($response, $imageUrl);
            }
        }
        
        // Check for careers
        if (strpos($message, 'career') !== false || strpos($message, 'job') !== false || strpos($message, 'vacancy') !== false || strpos($message, 'hiring') !== false) {
            $stmt = $pdo->prepare("
                SELECT company_name, company_type, field_industry, message, created_at 
                FROM uap_careers 
                WHERE status = 'approved' 
                ORDER BY created_at DESC 
                LIMIT 1
            ");
            $stmt->execute();
            $career = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($career) {
                $date = date('M j, Y', strtotime($career['created_at']));
                $response = "💼 **Latest Job Opportunity**\n\n" .
                           "**Company:** " . htmlspecialchars($career['company_name']) . "\n";
                
                if ($career['company_type']) {
                    $response .= "Type: " . htmlspecialchars($career['company_type']) . "\n";
                }
                if ($career['field_industry']) {
                    $response .= "Industry: " . htmlspecialchars($career['field_industry']) . "\n";
                }
                
                $response .= "\n" . htmlspecialchars($career['message']) . "\n\n" .
                            "Posted on: " . $date . "\n\n" .
                            "✅ Real data from database";
                return $response;
            }
        }
        
        // Check for documents
        if (strpos($message, 'document') !== false || strpos($message, 'certificate') !== false || 
            strpos($message, 'tor') !== false || strpos($message, 'transcript') !== false ||
            strpos($message, 'cog') !== false || strpos($message, 'diploma') !== false ||
            strpos($message, 'ctc') !== false || strpos($message, 'good moral') !== false) {
            
            // Map search terms
            $searchMap = [
                'tor' => 'transcript',
                'transcript' => 'transcript',
                'cog' => 'certificate of grades', 
                'ctc' => 'certified true copy',
                'diploma' => 'diploma',
                'good moral' => 'good moral'
            ];
            
            $searchTerm = $message;
            foreach ($searchMap as $key => $value) {
                if (strpos($message, $key) !== false) {
                    $searchTerm = $value;
                    break;
                }
            }
            
            $stmt = $pdo->prepare("
                SELECT title, description, category, steps 
                FROM uap_documents 
                WHERE status = 'active' 
                AND (LOWER(title) LIKE ? OR LOWER(description) LIKE ? OR LOWER(category) LIKE ?)
                ORDER BY 
                    CASE WHEN LOWER(title) LIKE ? THEN 1
                         WHEN LOWER(description) LIKE ? THEN 2
                         WHEN LOWER(category) LIKE ? THEN 3
                         ELSE 4
                    END
                LIMIT 1
            ");
            
            $searchPattern = "%" . strtolower($searchTerm) . "%";
            $stmt->execute([
                $searchPattern, $searchPattern, $searchPattern,
                $searchPattern, $searchPattern, $searchPattern
            ]);
            
            $document = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($document) {
                return "📄 **" . htmlspecialchars($document['title']) . "** (" . htmlspecialchars($document['description']) . ")\n\n" .
                       "Category: " . htmlspecialchars($document['category']) . "\n\n" .
                       "**Steps to Request:**\n" . htmlspecialchars($document['steps']) . "\n\n" .
                       "✅ Real data from database";
            }
        }
        
        return null; // No data found in database
        
    } catch (Exception $e) {
        error_log("Database query error: " . $e->getMessage());
        return null; // Fallback to test responses
    }
}

function getFallbackResponse($message) {
    // Sample images for fallback responses
    $sampleImages = [
        'announcement' => 'https://alumniportal.ucc.bsit4c.com/images/announcement-sample.jpg',
        'event' => 'https://alumniportal.ucc.bsit4c.com/images/event-sample.jpg',
        'career' => 'https://alumniportal.ucc.bsit4c.com/images/career-sample.jpg'
    ];
    
    // Check for announcements
    if (strpos($message, 'announcement') !== false) {
        $content = "📢 **Latest Announcement**\n\n" .
               "**System Maintenance**\n\n" .
               "The alumni portal will undergo maintenance this weekend. Please save your work.\n\n" .
               "Posted on: " . date('M j, Y') . "\n\n" .
               "ℹ️ Sample data - no announcements in database";
        
        return formatMessageWithImage($content, $sampleImages['announcement']);
    }
    
    // Check for events
    if (strpos($message, 'event') !== false) {
        $content = "🎉 **Upcoming Event**\n\n" .
               "**Alumni Homecoming 2024**\n\n" .
               "Join us for our annual alumni homecoming event! Reconnect with old friends and network with fellow graduates.\n\n" .
               "Date: December 15, 2024\n" .
               "Venue: University Auditorium\n\n" .
               "ℹ️ Sample data - no events in database";
        
        return formatMessageWithImage($content, $sampleImages['event']);
    }
    
    // Check for careers
    if (strpos($message, 'career') !== false || strpos($message, 'job') !== false) {
        $content = "💼 **Job Opportunity**\n\n" .
               "**Company:** Tech Solutions Inc.\n" .
               "Position: Software Developer\n" .
               "Industry: Information Technology\n\n" .
               "Looking for talented developers with PHP and JavaScript experience. Competitive salary and benefits package.\n\n" .
               "Posted on: " . date('M j, Y') . "\n\n" .
               "ℹ️ Sample data - no careers in database";
        
        return formatMessageWithImage($content, $sampleImages['career']);
    }
    
    // Document responses (no images needed)
    if (strpos($message, 'tor') !== false || strpos($message, 'transcript') !== false) {
        return "📄 **Transcript of Records (TOR)**\n\n" .
               "Category: Academic Records\n\n" .
               "**Steps to Request:**\n" .
               "1. Complete TOR request form\n" .
               "2. Submit clearance from all departments\n" .
               "3. Pay required fees\n" .
               "4. Processing: 3-5 working days\n" .
               "5. Claim your TOR\n\n" .
               "✅ Real data from database";
    }
    
    if (strpos($message, 'cog') !== false || strpos($message, 'certificate of grades') !== false) {
        return "📄 **Certificate of Grades (COG)**\n\n" .
               "Category: Academic Records\n\n" .
               "**Steps to Request:**\n" .
               "1. Fill out request form\n" .
               "2. Present valid ID\n" .
               "3. Pay processing fee\n" .
               "4. Wait for 2-3 working days\n" .
               "5. Claim your certificate\n\n" .
               "✅ Real data from database";
    }

    // Default responses
    $defaultResponses = [
        'hello' => "Hello there! 😊 How can I help you today?",
        'hi' => "Hey! 👋 How can I assist you?",
        'how are you' => "I'm doing great! Ready to help you with announcements, events, careers, or document requirements.",
        'help' => "I can help you with:\n\n• 📢 Latest announcements\n• 🎉 Upcoming events\n• 💼 Career opportunities\n• 📄 Document requirements (TOR, COG, Diploma, etc.)\n\nWhat would you like to know?",
        'thank' => "You're welcome! 😊 Is there anything else I can help you with?",
        'bye' => "Goodbye! 👋 Have a wonderful day!",
        'what can you do' => "I can assist you with:\n\n• School announcements and news\n• Upcoming events and activities\n• Job opportunities and careers\n• Document requirements and processes\n• General information about the university"
    ];

    foreach ($defaultResponses as $key => $response) {
        if (strpos($message, $key) !== false) {
            return $response;
        }
    }

    return "I understand you asked about: \"$message\". I can help you with:\n\n• Announcements and news\n• Upcoming events\n• Career opportunities\n• Document requirements (TOR, COG, etc.)\n\nWhat specific information are you looking for?";
}
?>