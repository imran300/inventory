<?php if ($this->session->flashdata('msg')) { ?>


    <div class="alert alert-success fade in">

        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>

        <i class="fa-ok alert-icon s24"></i> <strong><?= $this->session->flashdata('msg'); ?></strong>

    </div>


<?php } ?>


<div class=row>

    <!-- Start .row -->

    <div class=col-lg-5>

        <!-- Start col-lg-12 -->

        <div class="panel panel-default toggle">

            <!-- Start .panel -->

            <div class=panel-heading>

                <h3 class=panel-title>Add User</h3>

            </div>

            <div class=panel-body>

                <?php $attributes = array('class' => 'form-horizontal group-border hover-stripped', 'id' => 'myform', 'method' => 'post');
                echo form_open('users/create_user', $attributes); ?>

                <div class=form-group>

                    <label class="col-lg-2 col-md-2 col-sm-12 control-label">Employee</label>


                    <div class="col-lg-6 col-md-6">

                        <select class="form-control select2" required="required" name="emp_no">

                            <option value="0">Select Employee</option>

                            <?php foreach ($employeelist as $employeelist): ?>

                                <option
                                    value="<?php echo $employeelist->EMP_ID; ?>"><?= html_escape($employeelist->EMP_NAME) ?></option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                </div>

                <div class=form-group>

                    <label class="col-lg-2 col-md-2 col-sm-12 control-label">Group</label>


                    <div class="col-lg-6 col-md-6">

                        <select class="form-control select2" required="required" name="group_no">

                            <option value="0">Select Group</option>

                            <?php foreach ($grouplist as $grouplist): ?>

                                <option
                                    value="<?php echo $grouplist->GROUP_ID; ?>"><?= html_escape($grouplist->GROUP_NAME) ?></option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                </div>

                <div class=form-group>

                    <label class="col-lg-2 col-md-2 col-sm-12 control-label">Username</label>

                    <div class="col-lg-6 col-md-6">

                        <input class=form-control required name="username" placeholder="" autofocus>

                    </div>

                </div>

                <div class=form-group>

                    <label class="col-lg-2 col-md-2 col-sm-12 control-label">Password</label>

                    <div class="col-lg-6 col-md-6">

                        <input type=password name="password" required class=form-control placeholder="">

                    </div>

                </div>

                <!-- End .form-group  -->

                <div class=form-group>

                    <label class="col-lg-2 col-md-2 col-sm-12 control-label"></label>

                    <div class="col-lg-2 col-md-2">

                        <?php echo $My_Controller->savePermission ?>

                    </div>

                </div>

                <?= form_close() ?>

            </div>

        </div>

        <!-- End .panel -->

    </div>

    <!-- End col-lg-5 -->

    <div class=col-lg-7>

        <!-- col-lg-12 start here -->

        <div class="panel panel-default plain toggle panelClose panelRefresh">

            <!-- Start .panel -->

            <div class="panel-heading white-bg">

                <h4 class=panel-title>Users List</h4>

            </div>

            <div class=panel-body>

                <table class="table display" id="example1">

                    <thead>

                    <tr>

                        <th>Employee</th>

                        <th>Group Name</th>

                        <th>Username</th>

                        <th>Cell #</th>
                        <th>Status</th>
                        <th>
                            Actions
                        </th>

                    <tbody>


                    <?php


                    foreach ($userlist as $userlists) { ?>


                    <tr class=gradeX>

                        <td><?= html_escape($userlists->EMP_NAME) ?>

                        <td><?= html_escape($userlists->GROUP_NAME) ?>

                        <td><?= html_escape($userlists->USER_NAME) ?>

                        <td class=center><?= html_escape($userlists->EMP_CELL) ?>

                        <td>
                            <?php
                            $active = $userlists->IS_ACTIVE == 1;
                            $action = $active ? 'deactiveStatus' : 'activeStatus';
                            echo form_open('users/' . $action . '/' . (int) $userlists->USER_ID);
                            ?>
                            <button type="submit" class="btn <?= $active ? 'btn-warning' : 'btn-success' ?>">
                                <?= $active ? 'Deactivate' : 'Activate' ?>
                            </button>
                            <?= form_close() ?>
                        </td>
                        <td>
                            <?= form_open('users/delete_users/' . (int) $userlists->USER_ID) ?>
                            <button type="submit" onclick="return confirm('Delete this user?')" <?= $My_Controller->deletePermission ?>
                                    class="btn btn-danger">Delete</button>
                            <?= form_close() ?>
                            <?php if ((string) $this->session->userdata('group_id') === '1') {
                                echo form_open('users/change_pass_by_admin/' . (int) $userlists->USER_ID);
                                ?>
                                <input type="password" name="new_pass" autocomplete="new-password" placeholder="New password" minlength="12" required>
                                <input type="password" name="new_pass2" autocomplete="new-password" placeholder="Confirm password" required>
                                <button type="submit" class="btn btn-warning">Reset password</button>
                                <?= form_close() ?>
                            <?php } ?>
                        </td>

                        <?php }
                        ?>

                        <?php //echo $this->pagination->create_links(); ?>

                </table>

            </div>

        </div>

        <!-- End .panel -->

    </div>
</div>
