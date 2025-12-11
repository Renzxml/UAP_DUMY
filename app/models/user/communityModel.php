<?php
class CommunityModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /* ================================
       📌 CHAPTERS
    ================================== */
    public function getAllChapters() {
        $stmt = $this->pdo->prepare("SELECT * FROM uap_chapter ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getChapterById($chapterId) {
        $stmt = $this->pdo->prepare("SELECT * FROM uap_chapter WHERE id = ?");
        $stmt->execute([$chapterId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✅ FIXED: Correctly fetch posts using uap_post_chapter
    public function getPostsByChapter($chapterId) {
        $sql = "SELECT 
                    p.*, 
                    u.first_name, 
                    u.last_name, 
                    CONCAT(u.first_name, ' ', u.last_name) AS author_name,
                    c.chapter_name
                FROM uap_post_chapter pc
                INNER JOIN uap_post p ON pc.post_id = p.id
                LEFT JOIN uap_users u ON p.author_id = u.id
                LEFT JOIN uap_chapter c ON pc.chapter_id = c.id
                WHERE pc.chapter_id = ?
                ORDER BY p.created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$chapterId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ================================
       📌 POSTS
    ================================== */
    public function getAllPosts() {
        $sql = "SELECT 
                    p.*, 
                    u.first_name, 
                    u.last_name, 
                    CONCAT(u.first_name, ' ', u.last_name) AS author_name,
                    c.chapter_name
                FROM uap_post p
                LEFT JOIN uap_users u ON p.author_id = u.id
                LEFT JOIN uap_post_chapter pc ON pc.post_id = p.id
                LEFT JOIN uap_chapter c ON pc.chapter_id = c.id
                WHERE p.visibility IN ('public', 'private')
                ORDER BY p.created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Handles both public and chapter-specific posts
    public function createPost($authorId, $title, $content, $visibility, $chapterId = null, $image = null) {
        $stmt = $this->pdo->prepare("
            INSERT INTO uap_post (author_id, title, content, image, visibility, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$authorId, $title, $content, $image, $visibility]);
        $postId = $this->pdo->lastInsertId();

        // If private, link to chapter
        if ($visibility === 'private' && $chapterId) {
            $link = $this->pdo->prepare("
                INSERT INTO uap_post_chapter (post_id, chapter_id, created_at)
                VALUES (?, ?, NOW())
            ");
            $link->execute([$postId, $chapterId]);
        }

        return $postId;
    }

    /* ================================
       📌 LIKES
    ================================== */
    public function getLikeCount($postId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM uap_likes WHERE post_id = ?");
        $stmt->execute([$postId]);
        return $stmt->fetchColumn();
    }

    public function userLiked($postId, $userId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM uap_likes WHERE post_id = ? AND id_users = ?");
        $stmt->execute([$postId, $userId]);
        return $stmt->fetchColumn() > 0;
    }

    public function toggleLike($postId, $userId) {
        if ($this->userLiked($postId, $userId)) {
            $stmt = $this->pdo->prepare("DELETE FROM uap_likes WHERE post_id = ? AND id_users = ?");
            $stmt->execute([$postId, $userId]);
            return ['action' => 'unliked', 'count' => $this->getLikeCount($postId)];
        } else {
            $stmt = $this->pdo->prepare("
                INSERT INTO uap_likes (post_id, id_users, item_type, created_at)
                VALUES (?, ?, 'post', NOW())
            ");
            $stmt->execute([$postId, $userId]);
            return ['action' => 'liked', 'count' => $this->getLikeCount($postId)];
        }
    }

    /* ================================
       📌 COMMENTS
    ================================== */
    public function getComments($postId) {
        $sql = "SELECT 
                    c.*, 
                    u.first_name, 
                    u.last_name,
                    CONCAT(u.first_name, ' ', u.last_name) AS author_name
                FROM uap_comments c
                LEFT JOIN uap_users u ON c.id_users = u.id
                WHERE c.post_id = ?
                ORDER BY c.created_at ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$postId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addComment($postId, $userId, $content) {
        $stmt = $this->pdo->prepare("
            INSERT INTO uap_comments (post_id, id_users, item_type, content, created_at)
            VALUES (?, ?, 'post', ?, NOW())
        ");
        $stmt->execute([$postId, $userId, $content]);
        return $this->getComments($postId);
    }

    public function getCommentCount($postId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM uap_comments WHERE post_id = ?");
        $stmt->execute([$postId]);
        return $stmt->fetchColumn();
    }
}
?>
