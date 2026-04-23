<?php

class Appointment {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function book($patientId, $doctorId, $date, $notes) {
        $stmt = $this->db->prepare("INSERT INTO appointments (patient_user_id, doctor_user_id, appointment_date, notes) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$patientId, $doctorId, $date, $notes]);
    }

    public function getPatientAppointments($patientId) {
        $stmt = $this->db->prepare("SELECT a.*, d.name as doctor_name FROM appointments a JOIN users d ON a.doctor_user_id = d.id WHERE a.patient_user_id = ? ORDER BY a.appointment_date DESC");
        $stmt->execute([$patientId]);
        return $stmt->fetchAll();
    }

    public function getDoctorAppointments($doctorId) {
        $stmt = $this->db->prepare("SELECT a.*, p.name as patient_name FROM appointments a JOIN users p ON a.patient_user_id = p.id WHERE a.doctor_user_id = ? ORDER BY a.appointment_date ASC");
        $stmt->execute([$doctorId]);
        return $stmt->fetchAll();
    }

    public function updateStatus($appointmentId, $status) {
        $stmt = $this->db->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $appointmentId]);
    }

    public function delete($appointmentId) {
        $stmt = $this->db->prepare("DELETE FROM appointments WHERE id = ?");
        return $stmt->execute([$appointmentId]);
    }
}
