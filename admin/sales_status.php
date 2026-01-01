<?php
include 'includes/session.php';

if(isset($_POST['id']) && isset($_POST['status'])){
    $id = $_POST['id'];
    $status = $_POST['status'];
    
    $conn = $pdo->open();
    
    try{
        $stmt = $conn->prepare("UPDATE sales SET status=:status WHERE id=:id");
        $stmt->execute(['status'=>$status, 'id'=>$id]);
        echo 'success';
    }
    catch(PDOException $e){
        echo 'error: ' . $e->getMessage();
    }
    
    $pdo->close();
}
else{
    echo 'error: missing parameters';
}
?>
