<?php

class aboutModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }


    public function getWelcomeMessage() {
        return "Welcome to our Alumni Portal!";
    }
}