	<!--  CONTENT  -->
    <section id="content">
			<div class="page page-tables-footable">
				<!-- bradcome -->
				<div class="b-b mb-10">
					<div class="row">
						<div class="col-sm-6 col-xs-12">
							<h1 class="h3 m-0">category Tables</h1>
							<small class="text-muted">Welcome to Falcon application</small>
						</div>
					</div>
				</div>

				<!-- row -->
				<div class="row">
					<div class="col-md-12">
						<section class="boxs ">
							<div class="boxs-header">
								<h3 class="custom-font hb-cyan">
									<strong>FooTable</strong> Example</h3>

							</div>
							<div class="boxs-body">
								<div class="form-group">
									<label for="filter" style="padding-top: 5px">Search:</label>
									<input id="filter" type="text" class="form-control rounded w-md mb-10 inline-block" />
								</div>
								<table id="searchTextResults" data-filter="#filter" data-page-size="5" class="footable table table-custom">
									<thead>
										<tr>
											<th>user_id</th>
											<th>u_name</th>
											<th>u_email</th>
											<th>u_mobile</th>
											<th>u_password</th>
											<th>u_address</th>
											<th>u_pincode</th>
											<th>u_status</th>
											<th>u_datereg</th>
											<th colspan="2">Action</th>
										</tr>
									</thead>
									<tbody>
									<?php
										foreach($data as $row)
											{
										?>
											<tr>
													<td><?php echo $row->user_id ?></td>
													<td><?php echo $row->u_name ?></td>
													<td><?php echo $row->u_email ?></td>
													<td><?php echo $row->u_mobile ?></td>
													<td><?php echo $row->u_password ?></td>
													<td><?php echo $row->u_address ?></td>
													<td><?php echo $row->u_pincode ?></td>
													<td>
													<?php
														if($row->u_status=='block')
														{
													?>	
																<a class="btn btn-raised btn-danger" href="<?php echo site_url()?>/userscontroller/status/<?php echo $row->user_id ?>"><?php echo $row->u_status ?></a>
													<?php
														}

														else
														{
													?>
																<a class="btn btn-raised btn-success" href="<?php echo site_url()?>/userscontroller/status/<?php echo $row->user_id ?>"><?php echo $row->u_status ?></a>
													<?php
														}
													?>
			
													</td>
													<td><?php echo $row->u_datereg ?></td>
													<td><a href="<?php echo site_url()?>/userscontroller/edit/<?php echo $row->user_id ?>"><i class=" fa fa-edit (alias)"></i></a></td>
													<td><a href="<?php echo site_url()?>/userscontroller/delete/<?php echo $row->user_id ?>"><i class="glyphicon glyphicon-trash"></i></a></td>
											</tr>
										<?php
											}

										?>
									</tfoot>
								</table>
							</div>
						</section>
					</div>
				</div>
			</div>
		</section>
		<!--/ CONTENT -->

	</div>
	<!--/ Application Content -->

	<!--  Vendor JavaScripts  -->
	<script src="<?php echo base_url() ?>assets/bundles/libscripts.bundle.js"></script>
	<script src="<?php echo base_url() ?>assets/bundles/vendorscripts.bundle.js"></script>
	<script src="<?php echo base_url() ?>assets/js/vendor/footable/footable.all.min.js"></script>
	<!--/ vendor javascripts -->

	<!--  Custom JavaScripts  -->
	<script src="<?php echo base_url() ?>assets/bundles/mainscripts.bundle.js"></script>	<!-- Custom Js -->

	<!--  Page Specific Scripts  -->
	<script >
		$(window).load(function () {
			$('.footable').footable();
		});
	</script>
</body>

<!-- Mirrored from thememakker.com/templates/falcon/html/tables-footable.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 30 Dec 2019 06:44:54 GMT -->
</html>