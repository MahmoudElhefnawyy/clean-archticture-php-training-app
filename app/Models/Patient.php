<?php

class Patient {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function createProfile($userId) {
        $stmt = $this->db->prepare("INSERT INTO patients (user_id) VALUES (?)");
        return $stmt->execute([$userId]);
    }

    public function getProfile($userId) {
        $stmt = $this->db->prepare("SELECT p.*, u.name, u.email FROM patients p JOIN users u ON p.user_id = u.id WHERE p.user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    public function updateProfile($userId, $medicalHistory, $phone) {
        $stmt = $this->db->prepare("UPDATE patients SET medical_history = ?, phone = ? WHERE user_id = ?");
        return $stmt->execute([$medicalHistory, $phone, $userId]);
    }
}
