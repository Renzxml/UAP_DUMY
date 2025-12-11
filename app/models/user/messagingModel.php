<?php

class messagingModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllCareers(){
        // $sql = 'SELECT * FROM uap_careers';
        // $stmt = $this->pdo->prepare($sql);
        // $stmt->execute();
        // return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCareersById(){

    }

    public function postCareers(){

        
    }
}