<?php

class adminModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // ✅ Fetch all admins (role_id 1 = superadmin, 2 = admin)
    public function getAdmins() {
        $query = "SELECT u.id, u.first_name, u.last_name, u.email, u.is_active, u.role_id, r.role_name 
                  FROM uap_users u
                  LEFT JOIN uap_user_roles r ON u.role_id = r.id
                  WHERE u.role_id IN (1, 2)
                  ORDER BY u.role_id, u.first_name";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Add a new admin (role_id 2 = admin)
    public function addAdmin($first_name, $last_name, $email, $token) {
        $stmt = $this->pdo->prepare("
            INSERT INTO uap_users 
            (first_name, last_name, email, role_id, is_active, activation_token, status, created_at)
            VALUES (:first_name, :last_name, :email, 2, 0, :token, 'pending', NOW())
        ");
        $stmt->execute([
            ':first_name' => $first_name,
            ':last_name'  => $last_name,
            ':email'      => $email,
            ':token'      => $token
        ]);
        return $this->pdo->lastInsertId();
    }



     // ✅ Delete admin by ID (only allow deleting admins, not superadmins)
    public function deleteAdminById($id) {
        $stmt = $this->pdo->prepare("DELETE FROM uap_users WHERE id = :id AND role_id = 2");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount(); // returns number of rows deleted
    }



    // Get admin by token
    public function getAdminByToken($token) {
        $stmt = $this->pdo->prepare("SELECT * FROM uap_users WHERE activation_token = :token");
        $stmt->execute(['token' => $token]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Activate admin by updating password and activation status
    public function activateAdmin($admin, $password) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->pdo->prepare("
            UPDATE uap_users
            SET password = :password, is_active = 1, status = 'approved', activation_token = NULL
            WHERE id = :id AND activation_token = :token
        ");
        return $stmt->execute([
            'password' => $hashed,
            'id'      => $admin['id'],
            'token'   => $admin['activation_token']
        ]);
    }
}
