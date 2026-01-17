<?php
require_once __DIR__ . '/../models/StudentModel.php';

class StudentController extends BaseController {

    public function index() {
        $this->view('students/index');
    }

    // 8.1 LIST
    public function list() {
        header('Content-Type: application/json');
        $m = new StudentModel();
        echo json_encode($m->getAll());
    }

    // FIND (EDIT)
    public function find() {
        header('Content-Type: application/json');
        $m = new StudentModel();
        echo json_encode($m->find($_GET['id']));
    }

    // 8.2 + 8.3 CREATE / UPDATE
    public function save() {
        header('Content-Type: application/json');
        $err = [];

        if ($_POST['code'] == '') $err['code'] = 'Bắt buộc';
        if ($_POST['full_name'] == '') $err['full_name'] = 'Bắt buộc';
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL))
            $err['email'] = 'Email không hợp lệ';

        if ($err) {
            echo json_encode(['success'=>false,'errors'=>$err]);
            return;
        }

        $m = new StudentModel();
        empty($_POST['id']) ? $m->create($_POST) : $m->update($_POST);
        echo json_encode(['success'=>true]);
    }

    // 8.4 DELETE
    public function delete() {
        header('Content-Type: application/json');
        (new StudentModel())->delete($_GET['id']);
        echo json_encode(['success'=>true]);
    }
}
