<?php

class careersModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllCareers() {
        $sql = 'SELECT * FROM uap_careers WHERE status = :status';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['status' => 'approved']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getCareersById(){

    }

    public function postCareers(){

        
    }
}