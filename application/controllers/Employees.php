<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');


/*
*	@author : Imran Shah
*  @support: shahmian@gmail.com
*	date	: 18 April, 2018
*	Kandi Inventory Management System
 * website: phptiger.com
*  version: 1.0
*/
/**
 * Class dashboard
 *
 * @property CI_Session session
 * @property Main_model Main_model
 */
//Extending all Controllers from Core Controller (MY_Controller)
class Employees extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('user_id')) {
        } else {
            redirect(base_url() . 'index.php/Users/login');
        }
    }

    // A view function for add new employee
    public function add_employee()
    {
        $group_id = $this->session->userdata("group_id");
        if ($group_id != 1) {
            $Page = $this->General->check_url_permission_single();
        }
        $this->header();

        $this->load->view('employee/add_employee');

        $this->footer();
    }

    private function employeePicture($default)
    {
        $file = isset($_FILES['file_picture']) ? $_FILES['file_picture'] : null;
        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return $default;
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            show_error('Image upload failed.', 400);
        }
        $types = array('jpg' => IMAGETYPE_JPEG, 'jpeg' => IMAGETYPE_JPEG, 'gif' => IMAGETYPE_GIF, 'png' => IMAGETYPE_PNG);
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $image = @getimagesize($file['tmp_name']);
        if (!$image || !isset($types[$extension]) || $image[2] !== $types[$extension]) {
            show_error('Invalid image upload.', 400);
        }
        $path = 'uploads/images/' . bin2hex(random_bytes(16)) . '.' . $extension;
        if (!move_uploaded_file($file['tmp_name'], FCPATH . $path)) {
            show_error('Image storage failed.', 500);
        }
        return $path;
    }

    // Adding new employees
    public function insert_employee()
    {
        if ($this->input->method() !== 'post') {
            show_error('POST required.', 405);
        }
        if ($this->session->userdata('group_id') != 1) {
            $this->General->check_url_permission_single();
        }
        $this->load->library('form_validation');
        $this->form_validation->set_rules('emp_name', 'Employee Name', 'trim|required|min_length[5]|max_length[12]');
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', 'Invalid Input');
            redirect(base_url() . 'index.php/Employees/add_employee');
        } else {
            $this->load->model('Main_model');
            $record = $this->Main_model->fetch_maxid("employee_profile");
            foreach ($record as $record) {

                $Maxtype = $record->EMP_ID;
            }
            $EMP_ID = $Maxtype + 1;
            $picture = $this->employeePicture('uploads/images/no_avatar.jpg');
            $user_id = $this->session->userdata('user_id');
            $data = array(
                'EMP_ID' => $EMP_ID,
                'EMP_NAME' =>  $this->security->xss_clean($this->input->post('emp_name')),
                'EMP_EMAIL' =>  $this->security->xss_clean($this->input->post('fname')),
                'EMP_ADDRESS' =>  $this->security->xss_clean($this->input->post('curr_address')),
                'EMP_GENDER' => $this->input->post('per_address'),
                'EMP_PHONE' =>  $this->security->xss_clean($this->input->post('contact_no')),
                'EMP_CELL' =>  $this->security->xss_clean($this->input->post('mobile_no')),
                'EMP_DATE' => date('Y-m-d'),
                'CREATED_DATE' => date('Y-m-d'),
                'CREATED_USERID' => $user_id

            );
            if ($picture != '') {

                $data['EMP_PIC'] = $picture;
            }


            $this->db->insert('employee_profile', $data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissable">
   <button type="button" class="close" data-dismiss="alert"
      aria-hidden="true">
      &times;
   </button>
   <span>Record added Successfully..!</span>
</div>');
            redirect(base_url() . 'index.php/employees/employee_list');
        }
    }


    // Updating employee information
    public function update_employee()
    {
        if ($this->input->method() !== 'post') {
            show_error('POST required.', 405);
        }
        if ($this->session->userdata('group_id') != 1) {
            $this->General->check_url_permission_single();
        }
        $employeeId = $this->input->post('emp_id');
        if (!is_string($employeeId) || !ctype_digit($employeeId)
            || !$this->db->get_where('employee_profile', array('EMP_ID' => $employeeId))->row()) {
            show_404();
        }
        $this->load->library('form_validation');
        $this->form_validation->set_rules('emp_name', 'Employee Name', 'trim|required|min_length[5]|max_length[12]');
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', 'Invalid Input');
            redirect(base_url() . 'index.php/employees/employee_list');
        } else {


            $picture = $this->employeePicture('');
            $user_id = $this->session->userdata('user_id');
            $data = array(
                'EMP_NAME' =>  $this->security->xss_clean($this->input->post('emp_name')),
                'EMP_EMAIL' =>  $this->security->xss_clean($this->input->post('emp_email')),
                'EMP_ADDRESS' =>  $this->security->xss_clean($this->input->post('caddress')),
                'EMP_GENDER' => $this->input->post('emp_gender'),
                'EMP_PHONE' =>  $this->security->xss_clean($this->input->post('emp_phone')),
                'EMP_CELL' =>  $this->security->xss_clean($this->input->post('emp_cell')),
                'EMP_DATE' => date('Y-m-d'),
                'CREATED_DATE' => date('Y-m-d'),
                'CREATED_USERID' => $user_id

            );
            if ($picture != '') {

                $data['EMP_PIC'] = $picture;
            }

            $where = array('EMP_ID' => $employeeId);
            $this->db->update('employee_profile', $data, $where);
            $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissable">
   <button type="button" class="close" data-dismiss="alert"
      aria-hidden="true">
      &times;
   </button>
   <span>Record Updated Successfully..!</span>
</div>');

            redirect(base_url() . 'index.php/employees/employee_list');
        }
    }

    // List of all employees
    public function employee_list()
    {
        $group_id = $this->session->userdata("group_id");
        if ($group_id != 1) {
            $Page = $this->General->check_url_permission_single();
        }
        $data['employees'] = $this->General->fetch_records("employee_profile");
        $this->header($title = 'Employees List');
        $this->load->view('employee/employee_list', $data);
        $this->footer();
    }
    // Employee details
    public function employee_detail()
    {

        $id = $this->uri->segment(3);
        $where = array('EMP_ID' => $id);
        $this->header();
        $data['empDetail'] = $this->Main_model->single_row('employee_profile', $where, 's');
        $this->load->view('employee/emp_details', $data);
        $this->footer();
    }
    // Edit employee form
    public function edit_employee($id)
    {
        $group_id = $this->session->userdata("group_id");
        if ($group_id != 1) {
            $Page = $this->General->check_url_permission_single();
        }
        $data['record'] = $this->General->select_where('employee_profile', array('EMP_ID' => $id), 's');
        if (!$data['record']) {
            show_404();
        }
        $this->header();
        $this->load->view('employee/edit_employee', $data);
        $this->footer();
    }
}
