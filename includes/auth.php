<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

function require_login(){
    if(!isset($_SESSION['user_id'])){
        header('Location: /pages/login.php');
        exit;
    }
}

function require_admin(){
    require_login();
    if(($_SESSION['role'] ?? '') !== 'admin'){
        http_response_code(403);
        exit('Access denied.');
    }
}