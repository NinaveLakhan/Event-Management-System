<!-- CONTENT -->
<section id="content">
			<div class="page page-forms-validate">
				<!-- bradcome -->
				<div class="bg-light lter b-b wrapper-md mb-10">
					<div class="row">
						<div class="col-sm-6 col-xs-12">
							<h1 class="h3 m-0">Validation Form</h1>
							<small class="text-muted">Welcome to Falcon application</small>
						</div>
					</div>
				</div>
				

				<div class="row">
					<div class="col-md-12">
						<section class="boxs">
							<div class="boxs-header">
								<h3 class="custom-font hb-blush">
									<strong>Type</strong> Validations</h3>
							</div>
							<div class="boxs-body">
								<form action="<?php echo site_url()?>/storecartcontroller/insert" method="post" class="form-horizontal" name="form4" role="form" id="form4" data-parsley-validate>
									<div class="form-group">
										<label class="col-sm-3 control-label">Enter Users</label>
										<div class="col-sm-9">
											<select class="form-control" name="uid" id="" onchange="getpro(this.value)">
                                                <option value="">Select Users</option>
                                                <?php
                                                    foreach($data as $row)
                                                    {
                                                ?>
                                                        <option value="<?php echo $row->user_id?>"><?php echo $row->u_name ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
										</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Enter Product</label>
										<div class="col-sm-9">
											<select class="form-control" name="pid" id="proname">
                                                <option>Select Product</option>
                                                <?php
                                                    foreach($data1 as $row)
                                                    {
                                                ?>
                                                    <option value="<?php echo $row->p_id?>"><?php echo $row->pname ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
										</div>
									</div>


									<hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Enter Quantity</label>
										<div class="col-sm-9">
											<input type="number" name="qty" class="form-control" placeholder="Enter Quantity"  required>
										</div>
									</div>
                                    

                                    <hr class="line-dashed full-witdh-line" />
									<div class="form-group">
										<label class="col-sm-3 control-label">Enter Totalment</label>
										<div class="col-sm-9">
											<input type="number" name="total" class="form-control" placeholder="Enter Totalment"  required>
										</div>
									</div>

							</div>
							<div class="boxs-footer text-center bg-tr-black lter dvd dvd-top">
								<button type="submit" class="btn btn-raised btn-success" id="form4Submit">Submit</button>
							</div>
						</section>
                        </form>
					</div>
				</div>
			</div>
		</section>
		<!--/ CONTENT -->
	</div>
	<!--/ Application Content -->
	<script>
		function getpro(id)
		{
			$.ajax({

				url:"<?php echo site_url()?>/storecartcontroller/getpro/"+id,
				method:"post",
				success:function(res)
				{
					$("#proname").html("<option>Select Product</option>")
					$("#proname").append(res);
				}
			});
		}
	</script>

	<!-- Vendor JavaScripts -->
	<script src="<?php echo base_url()?>assets/bundles/libscripts.bundle.js"></script>
	<script src="<?php echo base_url()?>assets/bundles/vendorscripts.bundle.js"></script>

	<script src="<?php echo base_url()?>assets/js/vendor/parsley/parsley.min.js"></script>
	<!--/ vendor javascripts -->

	<!-- Custom JavaScripts  -->
	<script src="<?php echo base_url()?>assets/bundles/mainscripts.bundle.js"></script> <!-- Custom Js --> 
	<!--/ custom javascripts -->

	<!-- Page Specific Scripts  -->
	<script >
		$(window).load(function () {
			$('#form1').parsley().subscribe('parsley:field:validate', function () {
				if ($('#form1').parsley().isValid()) {
					$('#form1Submit').prop('disabled', false);
				} else {
					$('#form1Submit').prop('disabled', true);
				}
			});

			$('#form1Submit').on('click', function () {
				$('#form1').submit();
			});

			$('#form2Submit').on('click', function () {
				$('#form2').submit();
			});

			$('#form3Submit').on('click', function () {
				$('#form3').submit();
			});

			$('#form4Submit').on('click', function () {
				$('#form4').submit();
			});
		});
	</script>
	<!--/ Page Specific Scripts -->
</body>

<!-- Mirrored from thememakker.com/templates/falcon/html/form-validate.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 30 Dec 2019 06:44:26 GMT -->
</html>