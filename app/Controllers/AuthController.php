<?php

require_once APP_ROOT . '/app/Models/User.php';
require_once APP_ROOT . '/app/Models/Patient.php';

class AuthController extends Controller {
    private $userModel;
    private $patientModel;

    public function __construct() {
        $this->userModel = new User();
        $this->patientModel = new Patient();
    }

    public function login() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect($_SESSION['user_role'] . '/dashboard');
        }
        $this->view('auth/login');
    }

    public function postLogin() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            $loggedInUser = $this->userModel->login($email, $password);

            if ($loggedInUser) {
                $_SESSION['user_id'] = $loggedInUser['id'];
                $_SESSION['user_name'] = $loggedInUser['name'];
                $_SESSION['user_role'] = $loggedInUser['role'];

                $this->redirect($loggedInUser['role'] . '/dashboard');
            } else {
                $data = [
                    'email' => $email,
                    'error' => 'Invalid email or password'
                ];
                $this->view('auth/login', $data);
            }
        }
    }

    public function register() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect($_SESSION['user_role'] . '/dashboard');
        }
        $this->view('auth/register');
    }

    public function postRegister() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);
            $role = trim($_POST['role']);

            if ($this->userModel->findByEmail($email)) {
                $data = [
                    'name' => $name,
                    'email' => $email,
                    'role' => $role,
                    'error' => 'Email is already taken'
                ];
                $this->view('auth/register', $data);
                return;
            }

            $userId = $this->userModel->register($name, $email, $password, $role);

            if ($userId) {
                if ($role === 'patient') {
                    $this->patientModel->createProfile($userId);
                }
                
                $_SESSION['user_id'] = $userId;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_role'] = $role;

                $this->redirect($role . '/dashboard');
            } else {
                die('Something went wrong');
            }
        }
    }

    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_role']);
        session_destroy();
        $this->redirect('login');
    }
}
