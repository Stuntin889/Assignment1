<?php
class Student {
    public function __construct(private PDO $db) {}

    public function all(): array {
        $stmt = $this->db->query("SELECT * FROM students ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function create(string $name, string $student_id, string $email): bool {
        $stmt = $this->db->prepare("
            INSERT INTO students (name, student_id, email)
            VALUES (:name, :student_id, :email)
        ");

        return $stmt->execute([
            "name" => $name,
            "student_id" => $student_id,
            "email" => $email
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM students WHERE id = :id");
        return $stmt->execute(["id" => $id]);
    }
}