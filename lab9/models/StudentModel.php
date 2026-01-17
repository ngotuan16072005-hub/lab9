<?php
class StudentModel {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM students")->fetch_all(MYSQLI_ASSOC);
    }

    public function find($id) {
        return $this->db->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();
    }

    public function create($d) {
        $stmt = $this->db->prepare(
            "INSERT INTO students(code,full_name,email,dob) VALUES (?,?,?,?)"
        );
        $stmt->bind_param("ssss", $d['code'],$d['full_name'],$d['email'],$d['dob']);
        $stmt->execute();
    }

    public function update($d) {
        $stmt = $this->db->prepare(
            "UPDATE students SET code=?, full_name=?, email=?, dob=? WHERE id=?"
        );
        $stmt->bind_param("ssssi",
            $d['code'],$d['full_name'],$d['email'],$d['dob'],$d['id']
        );
        $stmt->execute();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM students WHERE id=$id");
    }
}
