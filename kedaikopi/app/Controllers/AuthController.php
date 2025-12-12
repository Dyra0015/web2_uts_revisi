<?php
class AuthController{
public function loginForm($error=null){
    include __DIR__.'/../Views/layout/header.php'; 
    include __DIR__.'/../Views/login.php';
    include __DIR__.'/../Views/layout/footer.php';
}
public function login(){
    global $pdo;
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username=? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if($user && password_verify($password, $user['password'])){
    $_SESSION['user'] = ['id'=>$user['id_user'],'username'=>$user['username']];
    header('Location: index.php');
    }else{
    $this->loginForm('Username atau password salah');
    }
}
public function logout(){
    session_destroy();
    header('Location: index.php');
    }
}