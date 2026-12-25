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
 * Class users
 *
 * @property CI_Session session
 * @property User User
 * @property General General
 * @property Main_model Main_model
 * @property CI_Input input
 * @property CI_URI uri
 */
//Extending all Controllers from Core Controller (MY_Controller)
class Users extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    /*
     * when the software is installed
     * it redirects to this function
     * */
    public function login()
    {

        $this->load->view('users/login');
    }

    /*
     * Logging Out the user or Sign Out the user
     * logout function is in user model
     * */
    public function Logout()
    {

        $this->User->logout();
    }

    /*
     * Authentication function when user try's to login to his system.
     *
     * */
    public function loginauthen()
    {
        $email = $this->input->post('u_email');
        $password = $this->input->post('u_password');
        $login = $this->User->AuthLogin($email, $password);

        if ($login) {

            //DEFINE, VARIABLES IN SESSIONS.................
            $this->load->library('session');
            $this->session->sess_regenerate(TRUE);
            $this->session->set_userdata('password_version', $login['password_version']);
            $this->session->set_userdata("user_id", $login['USER_ID']);
            $this->session->set_userdata("group_id", $login['GROUP_ID']);
            $this->session->set_userdata("username", $login['USER_NAME']);
            $user_id = $this->session->userdata("user_id");

            $response = $this->Main_model->getUserDetails($user_id);
            //if user is a superadmin, set his name in session as custom
            if ($this->session->userdata('group_id') == 1) {
                $this->session->set_userdata("employee", "SUPERADMIN");
            } else {

                $this->session->set_userdata("employee", $response->EMP_NAME);
                $this->session->set_userdata("emp_pic", $response->EMP_PIC);
            }
            //Set Admin View & Other users.....
            if ($login['GROUP_ID'] == 1) {

                redirect(base_url() . 'index.php/Dashboard');
            } else {

                redirect(base_url() . 'index.php/Dashboard');
            }
        } else {

            $this->session->set_flashdata('msg', 'Username Or Password is Invalid');
            redirect(base_url() . 'index.php/Users/login');
        }
    }

    //Load View Form For User Creation.........
    public function add_user()
    {
        $group_id = $this->session->userdata("group_id");
        if ($group_id != 1) {
            $Page = $this->General->check_url_permission_single();
        }
        //Get employee list for drop down menu..................................
        $data['employeelist'] = $this->General->fetch_records("employee_profile");
        $data['grouplist'] = $this->General->fetch_records("usr_group");
        //Get user's list........................................................
        $data['userlist'] = $this->db->select('uu.USER_ID, uu.USER_NAME, uu.IS_ACTIVE, ug.GROUP_NAME, emp.EMP_NAME, emp.EMP_CELL')
            ->from('usr_user AS uu')
            ->join('usr_group AS ug', 'uu.GROUP_ID = ug.GROUP_ID')
            ->join('employee_profile AS emp', 'uu.EMP_NO = emp.EMP_ID', 'left')
            ->get()->result();

        $this->header($title = 'Add User');
        $this->load->view('users/add_user', $data);
        $this->footer();
    }

    //Get values and Create User................
    public function create_user()
    {
        if (!$this->session->userdata('user_id') || $this->input->method() !== 'post') {
            show_error('Access denied', 403);
        }
        $group_id = $this->session->userdata("group_id");
        if ($group_id != 1) {
            $Page = $this->General->check_url_permission_single();
        }
        $record = $this->General->fetch_maxid("usr_user");
        foreach ($record as $record) {
            $MaxGroup = $record->USER_ID;
        }
        $user_no = $MaxGroup + 1;
        $dt = date("Y-m-d H:i:s");
        $userid = $this->session->userdata('user_id');
        $password = $this->User->hashPassword($this->input->post('password'));
        $username = $this->input->post('username');
        $group = $this->input->post('group_no');
        if (!is_string($group) || !ctype_digit($group) || (string) (int) $group !== $group
            || ($group === '1' && (string) $group_id !== '1')) {
            show_error('Invalid user group.', 403);
        }
        $data_user = array(

            'USER_ID' => $user_no,
            "USER_NAME" => $username,
            "U_PASSWORD" => $password,
            "EMP_NO" => $this->input->post('emp_no'),
            "GROUP_ID" => $group,
            "IS_ACTIVE" => 1,
            "CREATED_USERID" => $userid,
            "CREATED_DATE" => $dt

        );

        $this->db->insert('usr_user', $data_user);
        $this->session->set_flashdata('msg', 'Add Successfully');
        redirect(base_url() . "index.php/Users/add_user");
    }

    // List all users
    public function list_users()
    {
        $group_id = $this->session->userdata("group_id");
        if ($group_id != 1) {
            $Page = $this->General->check_url_permission_single();
        }
        $this->header($title = 'Users List');
        $this->load->view();
        $this->footer();
    }

    // Delete specific user
    public function delete_users($id)
    {
        if (!$this->session->userdata('user_id') || $this->input->method() !== 'post') {
            show_error('Access denied', 403);
        }
        $group_id = $this->session->userdata("group_id");
        if ($group_id != 1) {
            $Page = $this->General->check_url_permission_single();
        }
        $this->db->where('USER_ID', $id);
        $this->db->delete('usr_user');

        $this->session->set_userdata('msg', 'User has been deleted successfully');
        redirect(base_url() . 'index.php/Users/add_user');
    }

    //status of user (Active)
    public function activeStatus()
    {
        if (!$this->session->userdata('user_id') || $this->input->method() !== 'post') {
            show_error('Access denied', 403);
        }
        $group_id = $this->session->userdata("group_id");
        if ($group_id != 1) {
            $Page = $this->General->check_url_permission_single();
        }
        $id = $this->uri->segment(3);
        $update = array(
            'IS_ACTIVE' => '1'

        );
        $where = array(
            'USER_ID' => $id

        );
        $data['users'] = $this->General->update_record($update, $where, 'usr_user');
        redirect(base_url() . "index.php/Users/add_user");
    }

    function _check_token($token)
    {
        return ($token === $_COOKIE[$this->csrf_cookie_name]);
    }

    //status of user (In-active)
    public function deactiveStatus()
    {
        if (!$this->session->userdata('user_id') || $this->input->method() !== 'post') {
            show_error('Access denied', 403);
        }

        $group_id = $this->session->userdata("group_id");
        if ($group_id != 1) {
            $Page = $this->General->check_url_permission_single();
        }
        $id = $this->uri->segment(3);
        $update = array(
            'IS_ACTIVE' => '0'

        );
        $where = array(
            'USER_ID' => $id

        );
        $data['users'] = $this->General->update_record($update, $where, 'usr_user');
        redirect(base_url() . "index.php/Users/add_user");
    }

    // Registering a new User Form
    public function register()
    {
        $group_id = $this->session->userdata("group_id");
        if ($group_id != 1) {
            $Page = $this->General->check_url_permission_single();
        }
        $this->load->view('users/register');
    }

    // Registering User Insert
    public function registration()
    {
        if (!$this->session->userdata('user_id') || $this->input->method() !== 'post') {
            show_error('Access denied', 403);
        }
        $group_id = $this->session->userdata("group_id");
        if ($group_id != 1) {
            $Page = $this->General->check_url_permission_single();
        }
        $full_name = $this->input->post('full_name');
        $user_name = $this->input->post('user_name');
        $password = $this->input->post('password');

        $data2 = array(
            'EMP_NAME' => $full_name,
            'CREATED_DATE' => date('Y-m-d')
        );
        $this->db->insert('employee_profile', $data2);

        $maxEmp = $this->General->find_maxid('EMP_ID', 'employee_profile');

        $record = $this->General->fetch_maxid("usr_user");
        foreach ($record as $record) {
            $MaxGroup = $record->USER_ID;
        }
        $user_no = $MaxGroup + 1;
        $data = array(
            'USER_ID' => $user_no,
            'USER_NAME' => $user_name,
            'U_PASSWORD' => $this->User->hashPassword($password),
            'EMP_NO' => $maxEmp->EMP_ID,
            'GROUP_ID' => 2,
            'IS_ACTIVE' => 0,
            'CREATED_DATE' => date('Y-m-d')
        );
        $this->db->insert('usr_user', $data);
        $this->session->set_flashdata('register', 'Registration is successful. You Can now Log in using your credentials');
        redirect(base_url() . 'index.php/Users/login');
    }

    // Change Password View
    public function change_password()
    {
        $userid = $this->session->userdata('userid');
        $this->header();
        $this->load->view('users/user_change_password');
        $this->footer();
    }

    // Changing password by user
    public function changePasswordByUser()
    {
        $userid = $this->session->userdata('user_id');
        if (!$userid || $this->input->method() !== 'post') {
            show_error('Access denied', 403);
        }
        $account = $this->db->get_where('usr_user', array('USER_ID' => $userid, 'IS_ACTIVE' => 1))->row();
        $password = $this->input->post('new_pass');
        if (!$account || !$this->User->matchesPassword($this->input->post('old_pass'), $account->U_PASSWORD)) {
            $this->General->set_msg('Old password does not match.', 2);
        } elseif (!$this->User->validPassword($password) || $password !== $this->input->post('new_pass2')) {
            $this->General->set_msg('Enter the same valid password twice.', 2);
        } else {
            $this->db->where('USER_ID', $userid)->where('U_PASSWORD', $account->U_PASSWORD)
                ->update('usr_user', array(
                    'U_PASSWORD' => $this->User->hashPassword($password),
                    'UPDATED_USERID' => $userid,
                    'UPDATED_DATE' => date('Y-m-d H:i:s')
                ));
            if ($this->db->affected_rows() !== 1) {
                show_error('Password update failed.', 409);
            }
            $this->User->logout();
        }
        redirect(base_url() . 'index.php/Users/change_password');
    }

    public function change_pass_by_admin($id)
    {
        if (!$this->session->userdata('user_id') || (string) $this->session->userdata('group_id') !== '1'
            || $this->input->method() !== 'post') {
            show_error('Access denied', 403);
        }
        $password = $this->input->post('new_pass');
        if (!ctype_digit((string) $id) || !$this->User->validPassword($password)
            || strlen($password) < 12 || $password !== $this->input->post('new_pass2')) {
            show_error('Enter the same password twice (12 to 72 bytes).', 400);
        }
        $account = $this->db->get_where('usr_user', array('USER_ID' => $id))->row();
        if (!$account || strcasecmp($account->USER_NAME, $password) === 0) {
            show_error('Invalid account or password.', 400);
        }
        $this->db->where('USER_ID', $id)->update('usr_user', array(
            'U_PASSWORD' => $this->User->hashPassword($password),
            'UPDATED_USERID' => $this->session->userdata('user_id'),
            'UPDATED_DATE' => date('Y-m-d H:i:s')
        ));
        if ($this->db->affected_rows() !== 1) {
            show_error('Password reset failed.', 500);
        }
        $this->session->set_flashdata('msg', 'Password reset successfully.');
        redirect(base_url() . 'index.php/Users/add_user');
    }
}
