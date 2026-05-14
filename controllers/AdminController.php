<?php
class AdminController{

public function dashboard(){
    if ($_SESSION['role'] != 'admin') {
        header('Location: ' . BASE_URL . '/user/login');
    }
    $users = User::connectedUsers();
    require  __DIR__ . '/../views/admin/dashboard.php';
}

public function users(){
    if ($_SESSION['role'] != 'admin') {
        header('Location: ' . BASE_URL . '/user/login');
    }
    $users = User::All();
    require  __DIR__ . '/../views/admin/listesUser.php';
}

public function delete($id=null){
    if ($_SESSION['role'] != 'admin') {
        header('Location: ' . BASE_URL . '/user/login');
    }
    $users = User::delete($id);
        header('Location: ' . BASE_URL . '/admin/users');
    // require  __DIR__ . '/../views/admin/users.php';
}
}