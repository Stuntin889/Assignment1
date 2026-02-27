<?php
class AuthController {
    public function __construct(private User $userModel) {}

    public function showLogin(?string $error = null): void {
        require __DIR__ . "/../views/login.php";
    }

    public function showRegister(?string $error = null): void {
        require __DIR__ . "/../views/register.php";
    }

    public function register(): void {
        $username = trim($_POST["username"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($username === "" || $email === "" || $password === "") {
            $this->showRegister("All fields are required.");
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->showRegister("Invalid email address.");
            return;
        }

        if ($this->userModel->findByEmail($email)) {
            $this->showRegister("Email already exists.");
            return;
        }

        $this->userModel->create($username, $email, $password);
        header("Location: index.php?action=login");
        exit;
    }

    public function login(): void {
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($email === "" || $password === "") {
            $this->showLogin("Email and password are required.");
            return;
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user || !password_verify($password, $user["password_hash"])) {
            $this->showLogin("Invalid email or password.");
            return;
        }

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        header("Location: index.php?action=dashboard");
        exit;
    }

    public function logout(): void {
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }
}