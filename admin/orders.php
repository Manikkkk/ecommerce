<?php include 'includes/session.php'; ?>
<?php include 'includes/modern_header.php'; ?>
<body>

<?php include 'includes/modern_sidebar.php'; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="admin-content">
    <!-- Content Header (Page header) -->
    <section class="content-header" style="margin-bottom: 2rem;">
      <h1>Orders Management</h1>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="card">
            <div class="card-body">
              <table id="example1" class="table table-bordered">
                <thead>
                  <th class="hidden"></th>
                  <th>Date</th>
                  <th>Buyer Name</th>
                  <th>Transaction#</th>
                  <th>Amount</th>
                  <th>Payment Method</th>
                  <th>Delivery Location</th>
                  <th>Status</th>
                  <th>Actions</th>
                </thead>
                <tbody>
                  <?php
                    $conn = $pdo->open();

                    try{
                      $stmt = $conn->prepare("SELECT sales.*, users.firstname, users.lastname, users.email, sales.id AS salesid, sales.status AS order_status FROM sales LEFT JOIN users ON users.id=sales.user_id ORDER BY sales_date DESC");
                      $stmt->execute();
                      foreach($stmt as $row){
                        $stmt = $conn->prepare("SELECT * FROM details LEFT JOIN products ON products.id=details.product_id WHERE details.sales_id=:id");
                        $stmt->execute(['id'=>$row['salesid']]);
                        $total = 0;
                        foreach($stmt as $details){
                          $subtotal = $details['price']*$details['quantity'];
                          $total += $subtotal;
                        }
                        $payment_method = isset($row['payment_method']) ? ucfirst($row['payment_method']) : 'N/A';
                        $delivery_location = isset($row['delivery_address']) ? $row['delivery_address'] : 'N/A';
                        $status = isset($row['order_status']) ? $row['order_status'] : 'pending';
                        $status_badge = '';
                        if($status == 'delivered') {
                          $status_badge = '<span class="badge bg-success">Delivered</span>';
                        } elseif($status == 'in_process') {
                          $status_badge = '<span class="badge bg-warning">In Process</span>';
                        } elseif($status == 'cancelled') {
                          $status_badge = '<span class="badge bg-danger">Cancelled</span>';
                        } else {
                          $status_badge = '<span class="badge bg-secondary">Pending</span>';
                        }
                        echo "
                          <tr>
                            <td class='hidden'></td>
                            <td>".date('M d, Y', strtotime($row['sales_date']))."</td>
                            <td>".$row['firstname'].' '.$row['lastname']."</td>
                            <td>".$row['pay_id']."</td>
                            <td>Rs. ".number_format($total, 2)."</td>
                            <td>".$payment_method."</td>
                            <td>".$delivery_location."</td>
                            <td>".$status_badge."</td>
                            <td>
                              <button type='button' class='btn btn-info btn-sm transact' data-id='".$row['salesid']."' title='View'><i class='fa fa-eye'></i></button>
                              <button type='button' class='btn btn-warning btn-sm status-btn' data-id='".$row['salesid']."' data-status='in_process' title='Mark In Process'><i class='fa fa-clock'></i></button>
                              <button type='button' class='btn btn-success btn-sm status-btn' data-id='".$row['salesid']."' data-status='delivered' title='Mark Delivered'><i class='fa fa-check'></i></button>
                              <button type='button' class='btn btn-danger btn-sm status-btn' data-id='".$row['salesid']."' data-status='cancelled' title='Cancel Order'><i class='fa fa-times'></i></button>
                            </td>
                          </tr>
                        ";
                      }
                    }
                    catch(PDOException $e){
                      echo $e->getMessage();
                    }

                    $pdo->close();
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>
     
</div>

<!-- Transaction Modal -->
<div class="modal fade" id="transaction" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Order Details</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				<div class="row mb-3">
					<div class="col-md-6">
						<h6>Customer Information</h6>
						<p><strong>Name:</strong> <span id="customer_name"></span></p>
						<p><strong>Email:</strong> <span id="customer_email"></span></p>
						<p><strong>Phone:</strong> <span id="customer_phone"></span></p>
						<p><strong>Delivery Location:</strong> <span id="delivery_location"></span></p>
					</div>
					<div class="col-md-6">
						<h6>Order Information</h6>
						<p><strong>Date:</strong> <span id="date"></span></p>
						<p><strong>Transaction ID:</strong> <span id="transid"></span></p>
						<p><strong>Payment Method:</strong> <span id="payment_method"></span></p>
						<p><strong>Estimated Delivery:</strong> <span id="delivery_date"></span></p>
						<p><strong>Status:</strong> <span id="order_status"></span></p>
					</div>
				</div>
				<h6>Order Items</h6>
				<table class="table table-bordered">
					<thead>
						<tr>
							<th>Product</th>
							<th>Price</th>
							<th>Quantity</th>
							<th>Subtotal</th>
						</tr>
					</thead>
					<tbody id="detail"></tbody>
					<tfoot>
						<tr>
							<td colspan="3" class="text-end"><strong>Total Amount:</strong></td>
							<td><strong id="total"></strong></td>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>
</div>

<?php include 'includes/modern_scripts.php'; ?>
<script>
$(document).ready(function(){
  $('#example1').DataTable();
  
  $(document).on('click', '.transact', function(e){
    e.preventDefault();
    var id = $(this).attr('data-id');
    $.ajax({
      type: 'POST',
      url: 'transact.php',
      data: {id:id},
      dataType: 'json',
      success:function(response){
        $('#customer_name').html(response.customer_name);
        $('#customer_email').html(response.customer_email);
        $('#customer_phone').html(response.customer_phone);
        $('#delivery_location').html(response.delivery_location);
        $('#date').html(response.date);
        $('#transid').html(response.transaction);
        $('#payment_method').html(response.payment_method);
        $('#delivery_date').html(response.delivery_date);
        $('#order_status').html(response.order_status);
        $('#detail').html(response.list);
        $('#total').html(response.total);
        var modal = new bootstrap.Modal(document.getElementById('transaction'));
        modal.show();
      }
    });
  });

  $("#transaction").on("hidden.bs.modal", function () {
      $('#detail').html('');
  });

  $(document).on('click', '.status-btn', function(){
    var id = $(this).attr('data-id');
    var status = $(this).attr('data-status');
    var confirmMsg = status === 'cancelled' ? 'Cancel this order?' : 'Update order status?';
    if(confirm(confirmMsg)){
      $.ajax({
        type: 'POST',
        url: 'sales_status.php',
        data: {id:id, status:status},
        success: function(response){
          if(response.indexOf('success') !== -1){
            alert('Status updated successfully!');
            location.reload();
          } else {
            alert('Error: ' + response);
          }
        },
        error: function(){
          alert('Failed to update status');
        }
      });
    }
  });
});
</script>
</body>
</html>
