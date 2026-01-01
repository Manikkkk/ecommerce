<?php
include 'includes/session.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $product_id = $_POST['product_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    
    $conn = $pdo->open();
    
    try{
        if(isset($_SESSION['user'])){
            $stmt = $conn->prepare("INSERT INTO reviews (product_id, user_id, name, rating, comment) VALUES (:product_id, :user_id, :name, :rating, :comment)");
            $stmt->execute([
                'product_id' => $product_id,
                'user_id' => $user['id'],
                'name' => $user['firstname'].' '.$user['lastname'],
                'rating' => $rating,
                'comment' => $comment
            ]);
        } else {
            $name = $_POST['name'];
            $stmt = $conn->prepare("INSERT INTO reviews (product_id, name, rating, comment) VALUES (:product_id, :name, :rating, :comment)");
            $stmt->execute([
                'product_id' => $product_id,
                'name' => $name,
                'rating' => $rating,
                'comment' => $comment
            ]);
        }
        
        echo json_encode(['success' => true]);
    }
    catch(PDOException $e){
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    
    $pdo->close();
}
?>
