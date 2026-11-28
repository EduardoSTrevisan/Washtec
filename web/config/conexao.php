<?php



require_once 'auth.php';


$host = 'localhost';
$port = '5432'; 
$dbname = 'washtec_v4'; 
$user = 'postgres';
$password = 'SUA_SENHA_AQUI'; 

$dsn = "pgsql:host=$host;port=$port;dbname=$dbname";

try {
    $pdo = new PDO($dsn, $user, $password);
    
   
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    

} catch (PDOException $e) {
    die("ERRO DE CONEXÃO: " . $e->getMessage());
}


?>