<?php
class BaseController {
    protected function view($view, $data = []) {
        extract($data);
        require __DIR__ . '/../views/layout.php';
    }
}
