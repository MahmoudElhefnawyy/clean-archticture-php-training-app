<?php

class Controller {
    public function view($view, $data = []) {
        if (file_exists(APP_ROOT . '/app/Views/' . $view . '.php')) {
            extract($data);
            require_once APP_ROOT . '/app/Views/' . $view . '.php';
        } else {
            die('View does not exist');
        }
    }

    public function redirect($url) {
        header('Location: ' . URL_ROOT . '/' . $url);
        exit;
    }
}
