<?php

class careersModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function insertCareerRequest($data) {
        $sql = "INSERT INTO uap_careers 
                (company_name, company_email_address, contact_number, contact_person, 
                 company_type, field_industry, message, status, created_at, updated_at) 
                VALUES (:company_name, :company_email_address, :contact_number, :contact_person, 
                        :company_type, :field_industry, :message, 'pending', NOW(), NOW())";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':company_name'         => $data['company_name'],
            ':company_email_address'=> $data['company_email_address'],
            ':contact_number'       => $data['contact_number'],
            ':contact_person'       => $data['contact_person'],
            ':company_type'         => $data['company_type'],
            ':field_industry'       => $data['field_industry'],
            ':message'              => $data['message']
        ]);
    }
}