<?php

require_once APP_ROOT . '/app/Models/Appointment.php';

class DoctorController extends Controller {
    private $appointmentModel;

    public function __construct() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'doctor') {
            $this->redirect('login');
        }
        $this->appointmentModel = new Appointment();
    }

    public function dashboard() {
        $appointments = $this->appointmentModel->getDoctorAppointments($_SESSION['user_id']);
        
        $data = [
            'appointments' => $appointments
        ];

        $this->view('doctor/dashboard', $data);
    }

    public function updateAppointment() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['appointment_id'];
            $status = $_POST['status'];
            $this->appointmentModel->updateStatus($id, $status);
            $this->redirect('doctor/dashboard');
        }
    }

    public function deleteAppointment() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['appointment_id'];
            $this->appointmentModel->delete($id);
            $this->redirect('doctor/dashboard');
        }
    }

    public function patients() {
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->prepare("
            SELECT u.id, u.name, u.email, p.medical_history, p.phone 
            FROM users u 
            JOIN patients p ON u.id = p.user_id 
            WHERE u.role = 'patient'
        ");
        $stmt->execute();
        $patients = $stmt->fetchAll();

        $data = [
            'patients' => $patients
        ];

        $this->view('doctor/patients', $data);
    }

    public function deletePatient() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $patientId = $_POST['patient_id'];
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("DELETE FROM users WHERE id = ? AND role = 'patient'");
            $stmt->execute([$patientId]);
            $this->redirect('doctor/patients');
        }
    }
}
