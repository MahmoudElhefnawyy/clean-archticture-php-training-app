<?php

require_once APP_ROOT . '/app/Models/Patient.php';
require_once APP_ROOT . '/app/Models/Appointment.php';

class PatientController extends Controller {
    private $patientModel;
    private $appointmentModel;
    private $userModel;

    public function __construct() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'patient') {
            $this->redirect('login');
        }
        $this->patientModel = new Patient();
        $this->appointmentModel = new Appointment();
        
        $this->userModel = new User();
    }

    public function dashboard() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
            $history = trim($_POST['medical_history']);
            $phone = trim($_POST['phone']);
            $this->patientModel->updateProfile($_SESSION['user_id'], $history, $phone);
            $this->redirect('patient/dashboard');
            return;
        }

        $profile = $this->patientModel->getProfile($_SESSION['user_id']);
        $appointments = $this->appointmentModel->getPatientAppointments($_SESSION['user_id']);
        
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT id, name FROM users WHERE role = 'doctor'");
        $doctors = $stmt->fetchAll();

        $data = [
            'profile' => $profile,
            'appointments' => $appointments,
            'doctors' => $doctors
        ];

        $this->view('patient/dashboard', $data);
    }

    public function postBook() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $doctorId = $_POST['doctor_id'];
            $date = $_POST['appointment_date'];
            $notes = trim($_POST['notes']);

            $this->appointmentModel->book($_SESSION['user_id'], $doctorId, $date, $notes);
            $this->redirect('patient/dashboard');
        }
    }

    public function cancelAppointment() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['appointment_id'];
            $this->appointmentModel->updateStatus($id, 'cancelled');
            $this->redirect('patient/dashboard');
        }
    }
}
