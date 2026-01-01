<?php include 'includes/session.php'; ?>
<?php include 'includes/modern_header.php'; ?>
<body>

<?php include 'includes/modern_sidebar.php'; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="admin-content">
    <!-- Content Header (Page header) -->
    <section class="content-header" style="margin-bottom: 2rem;">
      <h1>Sales History</h1>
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
                  <th>Full Details</th>
                </thead>
                <tbody>
                  <?php
                    $conn = $pdo->open();

                    try{
                      $stmt = $conn->prepare("SELECT *, sales.id AS salesid FROM sales LEFT JOIN users ON users.id=sales.user_id ORDER BY sales_date DESC");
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
                        echo "
                          <tr>
                            <td class='hidden'></td>
                            <td>".date('M d, Y', strtotime($row['sales_date']))."</td>
                            <td>".$row['firstname'].' '.$row['lastname']."</td>
                            <td>".$row['pay_id']."</td>
                            <td>Rs. ".number_format($total, 2)."</td>
                            <td>".$payment_method."</td>
                            <td>".$delivery_location."</td>
                            <td><button type='button' class='btn btn-info btn-sm btn-flat transact' data-id='".$row['salesid']."'><i class='fa fa-search'></i> View</button></td>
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
<!-- Date Picker -->
<script>
$(function(){
  //Date picker
  $('#datepicker_add').datepicker({
    autoclose: true,
    format: 'yyyy-mm-dd'
  })
  $('#datepicker_edit').datepicker({
    autoclose: true,
    format: 'yyyy-mm-dd'
  })

  //Timepicker
  $('.timepicker').timepicker({
    showInputs: false
  })

  //Date range picker
  $('#reservation').daterangepicker()
  //Date range picker with time picker
  $('#reservationtime').daterangepicker({ timePicker: true, timePickerIncrement: 30, format: 'MM/DD/YYYY h:mm A' })
  //Date range as a button
  $('#daterange-btn').daterangepicker(
    {
      ranges   : {
        'Today'       : [moment(), moment()],
        'Yesterday'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
        'Last 7 Days' : [moment().subtract(6, 'days'), moment()],
        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
        'This Month'  : [moment().startOf('month'), moment().endOf('month')],
        'Last Month'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
      },
      startDate: moment().subtract(29, 'days'),
      endDate  : moment()
    },
    function (start, end) {
      $('#daterange-btn span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
    }
  )
  
});
</script>
<script>
$(function(){
  $(document).on('click', '.transact', function(e){
    e.preventDefault();
    var id = $(this).data('id');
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
});
</script>
</body>
</html>
