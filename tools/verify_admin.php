<?php
try{
    $pdo=new PDO('mysql:host=localhost;dbname=mubende','root','root123');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $h=$pdo->query("SELECT password FROM tbl_staff WHERE email='admin@school.com'")->fetchColumn();
    echo password_verify('mickymike',$h) ? "OK" : "FAIL";
}catch(Exception $e){
    echo 'ERROR: '.$e->getMessage();
}
