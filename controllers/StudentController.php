<?php
class StudentController {
    public function __construct(private Student $studentModel) {}

    private function requireLogin(): void {
        if (!isset($_SESSION["user_id"])) {
            header("Location: index.php?action=login");
            exit;
        }
    }

    public function dashboard(): void {
        $this->requireLogin();
        $students = $this->studentModel->all();
        require __DIR__ . "/../views/dashboard.php";
    }

    public function showCreate(?string $error = null): void {
        $this->requireLogin();
        require __DIR__ . "/../views/create_student.php";
    }

    public function create(): void {
        $this->requireLogin();
        $name = trim($_POST["name"] ?? "");
        $student_id = trim($_POST["student_id"] ?? "");
        $email = trim($_POST["email"] ?? "");

        if ($name === "" || $student_id === "" || $email === "") {
            $this->showCreate("All fields are required.");
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->showCreate("Invalid student email address.");
            return;
        }

        $this->studentModel->create($name, $student_id, $email);
        header("Location: index.php?action=dashboard");
        exit;
    }

    public function delete(): void {
        $this->requireLogin();
        $id = (int)($_GET["id"] ?? 0);
        if ($id > 0) {
            $this->studentModel->delete($id);
        }
        header("Location: index.php?action=dashboard");
        exit;
    }
}