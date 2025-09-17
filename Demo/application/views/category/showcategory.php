	<!--  CONTENT  -->
    <section id="content">
			<div class="page page-tables-footable">
				<!-- bradcome -->
				<div class="b-b mb-10">
					<div class="row">
						<div class="col-sm-6 col-xs-12">
							<h1 class="h3 m-0"> </h1>
						</div>
					</div>
				</div>

				<!-- row -->
				<div class="row">
					<div class="col-md-12">
						<section class="boxs ">
							<div class="boxs-header">
								<h2 class="custom-font hb-cyan">
									<style>
										strong:hover {
											color: red;
											transition: color 1.0s;
										}
									</style>
									<strong>Events Show-Category</h2> </strong>

							</div>
							<div class="boxs-body">
								<div class="form-group">
									<label for="filter" style="padding-top: 5px; color:red;">Search:</label>
									<input id="filter" type="text" class="form-control rounded w-md mb-10 inline-block" />
								</div>
								<table id="searchTextResults" data-filter="#filter" data-page-size="5" class="footable table table-custom">
									<thead>
										<tr>
											<th style="color:blue;">#</th>
											<th style="color:blue;">cat_name</th>
											<th style="color:blue;">cat_status</th>
											<th style="color:blue;">cat_datereg</th>
											<th style="color:blue;" colspan="2">Action</th>
											
										</tr>
									</thead>
									<tbody>
									<?php
									
										foreach($event as $row)
										{
									?>
									
										<tr>
											<td><?php echo $row->cat_id ?></td>
											<td><?php echo $row->cat_name ?></td>
											<td>
											
											<?php
											if($row->cat_status=='block')
											{

											?>
												<a class="btn btn-raised btn-danger" href="<?php echo site_url()?>/showcontroller/status/<?php echo $row->cat_id ?>"><?php echo $row->cat_status ?></a>
											<?php
											}
											else
											{
											?>
												<a class="btn btn-raised btn-success" href="<?php echo site_url()?>/showcontroller/status/<?php echo $row->cat_id ?>"><?php echo $row->cat_status ?></a>
											<?php
											}
											?>
											</td>
											<td><?php echo $row->cat_datereg ?></td>
											<td><a href="<?php echo site_url()?>/showcontroller/edit/<?php echo $row->cat_id ?>"><i class=" fa fa-edit (alias)"></i></a></td>
											<td><a href="<?php echo site_url()?>/showcontroller/delete/<?php echo $row->cat_id ?>"><i class="glyphicon glyphicon-trash"></i></a></td>
											
										</tr>
									
									<?php
									}
									?>
									</tbody>
									<tfoot class="hide-if-no-paging">
										<tr>
											<td colspan="5" class="text-right">
												<ul class="pagination">
												</ul>
											</td>
										</tr>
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