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

class Install extends CI_Controller
{

    function __construct()
    {
        if (getenv('INVENTORY_ENABLE_INSTALL') !== '1') {
            show_404();
        }
        parent::__construct();
        $this->load->helper('url');
        $this->load->helper('file');
        // Cache control
        $this->output->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT');
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
        $this->output->set_header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
    }

    function index()
    {
        $this->load->view('install/index');
    }

    // -----------------------------------------------------------------------------------

    /*
     * Install the script here
     */
    function do_install($with = '')
    {
        $password = getenv('INVENTORY_ADMIN_PASSWORD');
        if ($this->input->method() !== 'post' || !is_string($password)
            || strlen($password) < 12 || strlen($password) > 72) {
            show_error('Installation requires a POST and a configured administrator password (12 to 72 bytes).', 403);
        }
        $confirmation = $this->input->post('admin_confirmation');
        if (!is_string($confirmation) || !hash_equals($password, $confirmation)) {
            show_error('Administrator confirmation failed.', 403);
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        if (!$hash) {
            show_error('Password hashing failed.', 500);
        }
        try {
            $mysqli = @new mysqli(getenv('INVENTORY_DB_HOST'), getenv('INVENTORY_DB_USER'),
                getenv('INVENTORY_DB_PASSWORD'), getenv('INVENTORY_DB_NAME'));
        } catch (mysqli_sql_exception $error) {
            $this->output->set_output('db_failed');
            return;
        }
        if ($mysqli->connect_errno) {
            $this->output->set_output('db_failed');
            return;
        }
        if ($mysqli->query('SHOW TABLES')->num_rows > 0) {
            show_error('Installation requires an empty database.', 409);
        }
        // The bundled schema encodes currency symbols in MySQL latin1.
        $mysqli->set_charset('latin1');
        $schema = file_get_contents(APPPATH . 'kandi_inventory.sql');
        if (!$schema || !$mysqli->multi_query($schema)) {
            show_error('Schema installation failed.', 500);
        }
        while ($mysqli->more_results()) {
            if (!$mysqli->next_result()) {
                show_error('Schema installation failed.', 500);
            }
        }
        $stmt = $mysqli->prepare("INSERT INTO usr_user
            (USER_ID, USER_NAME, U_PASSWORD, EMP_NO, IS_ACTIVE, GROUP_ID, CREATED_DATE)
            VALUES (1, 'superadmin', ?, '0', '1', 1, CURDATE())");
        $stmt->bind_param('s', $hash);
        if (!$stmt->execute()) {
            show_error('Installation failed.', 500);
        }
        $mysqli->close();
        $routes = str_replace('install', 'dashboard', read_file('./uploads/installation/routes.php'));
        if (!write_file('./application/config/routes.php', $routes)) {
            show_error('Route update failed.', 500);
        }
        $this->output->set_output('success');
    }
}
