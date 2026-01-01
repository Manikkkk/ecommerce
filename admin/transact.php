<?php
	include 'includes/session.php';

	$id = $_POST['id'];

	$conn = $pdo->open();

	$output = array('list'=>'');

	// Get sales and user info
	$stmt = $conn->prepare("SELECT sales.*, users.firstname, users.lastname, users.email, users.contact_info, users.address, sales.status AS order_status FROM sales LEFT JOIN users ON users.id=sales.user_id WHERE sales.id=:id");
	$stmt->execute(['id'=>$id]);
	$sale = $stmt->fetch();

	$output['customer_name'] = $sale['firstname'].' '.$sale['lastname'];
	$output['customer_email'] = $sale['email'];
	$output['customer_phone'] = $sale['delivery_phone'] ? $sale['delivery_phone'] : ($sale['contact_info'] ? $sale['contact_info'] : 'N/A');
	$output['delivery_location'] = $sale['delivery_address'] ? $sale['delivery_address'] : ($sale['address'] ? $sale['address'] : 'N/A');
	$output['transaction'] = $sale['pay_id'];
	$output['date'] = date('M d, Y', strtotime($sale['sales_date']));
	$output['payment_method'] = isset($sale['payment_method']) ? ucfirst($sale['payment_method']) : 'N/A';
	$output['current_status'] = isset($sale['order_status']) ? $sale['order_status'] : 'pending';
	
	$status = $output['current_status'];
	if($status == 'cancelled') {
		$output['delivery_date'] = 'None';
	} elseif($status == 'delivered') {
		$output['delivery_date'] = date('M d, Y');
	} else {
		$delivery_date = date('M d, Y', strtotime($sale['sales_date'].' +3 days'));
		$days_left = ceil((strtotime($sale['sales_date'].' +3 days') - time()) / 86400);
		$output['delivery_date'] = $days_left > 0 ? $delivery_date.' ('.$days_left.' days left)' : $delivery_date;
	}
	
	$status = $output['current_status'];
	if($status == 'delivered') {
		$output['order_status'] = '<span class="badge bg-success">Delivered</span>';
	} elseif($status == 'in_process') {
		$output['order_status'] = '<span class="badge bg-warning">In Process</span>';
	} elseif($status == 'cancelled') {
		$output['order_status'] = '<span class="badge bg-danger">Cancelled</span>';
	} else {
		$output['order_status'] = '<span class="badge bg-secondary">Pending</span>';
	}

	// Get order items
	$stmt = $conn->prepare("SELECT * FROM details LEFT JOIN products ON products.id=details.product_id WHERE details.sales_id=:id");
	$stmt->execute(['id'=>$id]);

	$total = 0;
	foreach($stmt as $row){
		$subtotal = $row['price']*$row['quantity'];
		$total += $subtotal;
		$output['list'] .= "
			<tr>
				<td>".$row['name']."</td>
				<td>Rs. ".number_format($row['price'], 2)."</td>
				<td>".$row['quantity']."</td>
				<td>Rs. ".number_format($subtotal, 2)."</td>
			</tr>
		";
	}
	
	$output['total'] = 'Rs. '.number_format($total, 2);
	$pdo->close();
	echo json_encode($output);

?>
