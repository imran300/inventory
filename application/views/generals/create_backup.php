<div class="row">
	<div class="col-sm-12">
		<?= form_open('Generals/create_backup_action', array('id' => 'backup')) ?>
		<section class="panel">
			<header class="panel-heading">
				<button type="submit" title="Create Backup"
						class="btn btn-primary"><i
						class="fa fa-download"></i> &nbsp; Backup
				</button>

			</header>
			<div class="panel-body">
				<p>
					<b>Total Tables :</b> &nbsp; <?php echo count($dbtables['all']); ?> &nbsp;
					<b>Total Rows:</b> &nbsp; <?php echo $dbtables['totalRows']; ?> &nbsp;
					<b>Total Size:</b> &nbsp; <?php echo $dbtables['totalSize']; ?>
				</p>
				<table class="table table-bordered table-striped">
					<thead>
					<tr>
						<th>
							<input class="all" type="checkbox" value="" id="select_all">
						</th>
						<th>Table Name</th>
						<th>Total Rows</th>
						<th>Size</th>
					</tr>
					</thead>
					<tbody id="tblbody">
					<?php foreach ($dbtables['all'] as $t): ?>
						<tr>
							<td>
								<input type="checkbox" class="checkboxcls"
									   name="dbtables[]" value="<?php echo html_escape($t->name); ?>" checked>
							</td>
							<td><?php echo html_escape($t->name); ?></td>
							<td><?php echo $t->rows; ?></td>
							<td><?php echo $t->size; ?></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
					<tfoot>
					<tr>
						<th></th>
						<th class="text-right">Total:</th>
						<th><?php echo $dbtables['totalRows']; ?></th>
						<th><?php echo $dbtables['totalSize']; ?></th>
					</tr>
					</tfoot>
				</table>
				<input type="hidden" name="getbackup" value="1"/>
			</div>
		</section>
		<?= form_close() ?>

	</div>
</div>

<script type="text/javascript">
    const selectAll = document.getElementById('select_all');
    const tables = document.querySelectorAll('#backup .checkboxcls');
    function updateSelection() {
        const selected = document.querySelectorAll('#backup .checkboxcls:checked').length;
        selectAll.checked = selected === tables.length;
        selectAll.indeterminate = selected > 0 && selected < tables.length;
    }
    selectAll.addEventListener('change', function () {
        tables.forEach(function (table) {
            table.checked = selectAll.checked;
        });
    });
    tables.forEach(function (table) {
        table.addEventListener('change', updateSelection);
    });
    updateSelection();
</script>

<script type="text/javascript">

	$("#backup").on('submit', (function (e) {
		e.preventDefault();
		toastr.info("Please wait request processing...");
		var fd = new FormData(this);
		$.ajax({
			url: '<?php echo site_url("Generals/create_backup_action") ?>',
			data: fd,
			type: "POST",
			contentType: false,
			processData: false,
			cache: false,
			success: function (res) {
				var res = $.parseJSON(res);
				if (res.msg_type === 'success') {
					toastr.success(res.message);
					setTimeout(function () {
						window.location = res.redirect_link;
					}, 2000);
				} else {
					$("#msg").html(res);
					toastr.error(res.message);
				}
			},
			error: function (xhr) {
				$("#msg").html("Error: - " + xhr.status + " " + xhr.statusText);
			}
		});
	}));
</script>
