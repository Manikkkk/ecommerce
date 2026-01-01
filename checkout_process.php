<?php
include 'includes/session.php';

if(isset($_POST['phone']) && isset($_SESSION['user'])){
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $payment_method = $_POST['payment_method'];
    
    $conn = $pdo->open();
    
    try{
        // Generate transaction ID
        $pay_id = 'TXN-'.time().'-'.$user['id'];
        
        // Create sales record with delivery address
        $stmt = $conn->prepare("INSERT INTO sales (user_id, pay_id, sales_date, delivery_address, delivery_phone, payment_method) VALUES (:user_id, :pay_id, :sales_date, :address, :phone, :payment_method)");
        $stmt->execute(['user_id'=>$user['id'], 'pay_id'=>$pay_id, 'sales_date'=>date('Y-m-d'), 'address'=>$address, 'phone'=>$phone, 'payment_method'=>$payment_method]);
        $sales_id = $conn->lastInsertId();
        
        // Get cart items
        $stmt = $conn->prepare("SELECT * FROM cart WHERE user_id=:user_id");
        $stmt->execute(['user_id'=>$user['id']]);
        
        // Insert order details
        foreach($stmt as $row){
            $stmt2 = $conn->prepare("INSERT INTO details (sales_id, product_id, quantity) VALUES (:sales_id, :product_id, :quantity)");
            $stmt2->execute(['sales_id'=>$sales_id, 'product_id'=>$row['product_id'], 'quantity'=>$row['quantity']]);
        }
        
        // Clear cart
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id=:user_id");
        $stmt->execute(['user_id'=>$user['id']]);
        
        $_SESSION['success'] = 'Order placed successfully! Transaction ID: '.$pay_id;
        header('location: orders.php');
    }
    catch(PDOException $e){
        $_SESSION['error'] = $e->getMessage();
        header('location: cart_view.php');
    }
    
    $pdo->close();
}
else{
    $_SESSION['error'] = 'Fill up checkout form';
    header('location: cart_view.php');
}
?>
