<?php
session_start();

require __DIR__ . "/config/database.php";
require __DIR__ . "/models/User.php";
require __DIR__ . "/models/Student.php";
require __DIR__ . "/controllers/AuthController.php";
require __DIR__ . "/controllers/StudentController.php";

$db = (new Database())->connect();

$userModel = new User($db);
$studentModel = new Student($db);

$auth = new AuthController($userModel);
$students = new StudentController($studentModel);

$action = $_GET["action"] ?? "login";

switch ($action) {
    // Auth
    case "register":
        $auth->showRegister();
        break;
    case "register_submit":
        $auth->register();
        break;
    case "login":
        $auth->showLogin();
        break;
    case "login_submit":
        $auth->login();
        break;
    case "logout":
        $auth->logout();
        break;

    // Students
    case "dashboard":
        $students->dashboard();
        break;
    case "student_create":
        $students->showCreate();
        break;
    case "student_create_submit":
        $students->create();
        break;
    case "student_delete":
        $students->delete();
        break;

    default:
        header("Location: index.php?action=login");
        exit;
}