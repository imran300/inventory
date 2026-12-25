<?php if($this->session->userdata('msg'))
    echo "<span class='alert alert-success'>".$this->session->userdata('msg')."</span>";
?>
<div class="row">
    <div class="col-xs-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Employee's List | <a
                        href='<?= base_url(); ?>employees/add_employee' class='btn btn-primary'>
                        Add Employee <i class="fa fa-plus"></i>
                    </a></h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div id="example2_wrapper" class="dataTables_wrapper form-inline dt-bootstrap">
                    <table class="display table table-bordered table-striped dataTable" id="example1">
                        <thead>
                        <tr>
                            <th>S.NO</th>
                            <th>EMP NAME</th>
                            <th>EMAIL</th>
                            <th>PIC</th>
                            <th>EDIT</th>
                            <th>DETAILS</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $i = 1;
                        if (!empty($employees)){
                        foreach ($employees as $results) {
                        $id = $results->EMP_ID; ?>


                        <tr class='gradeX'>

                            <td class='center'><?= $i ?></td>

                            <td><?= html_escape($results->EMP_NAME) ?></td>

                            <td><?= html_escape($results->EMP_EMAIL) ?></td>
                            <td>
                                <?php
                                $picture = (string) $results->EMP_PIC;
                                if (!preg_match('/\Auploads\/images\/[a-z0-9_. -]+\.(?:png|gif|jpe?g)\z/i', $picture)
                                    || !is_file(FCPATH . $picture)) {
                                    $picture = 'uploads/images/no_avatar.jpg';
                                }
                                ?>
                                <img src="<?= html_escape(base_url($picture)) ?>" width="60" height="70" alt="">
                            </td>

                            <td>
                                <?php if ($My_Controller->editPermission == NULL) {
                                    ?>
                                    <a href='<?= site_url('employees/edit_employee/' . (int) $results->EMP_ID) ?>'
                                       data-toggle='modal'
                                       class='btn btn-app' <?php echo $My_Controller->editPermission; ?>><i
                                            class='fa fa-pencil-square-o'></i>
                                        Edit
                                    </a>
                                <?php } else {
                                    echo "<span class='btn btn-danger'>No Access</span>";
                                } ?>
                            </td>
                            <td>
                                <a href='<?= base_url() ?>employees/employee_detail/<?= html_escape($results->EMP_ID) ?>'
                                   class='btn btn-app'><i class='fa fa-file-text'></i> Details</a>
                            </td>
                            <?php

                            $i++;
                            }
                            }


                            ?>
                        </tbody>
                    </table>

                </div>
            </div>
            <!-- /.box-body -->
        </div>
        <!-- /.box -->

    </div>
    <!-- /.col -->
</div>
<!-- page end-->