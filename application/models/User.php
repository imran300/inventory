<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');


/*
 *	@author : Imran Shah
 *  @support: shahmian@gmail.com
 *	date	: 18 October, 2017
 *	Kandi Inventory Management System
 *	https://phptiger.com
 *  version: 1.0
 */

class User extends CI_Model
{

    function index()
    {

    }

    // auth login
    public function AuthLogin($email, $password)
    {
        if (!is_string($email) || !is_string($password)) {
            return false;
        }
        $accounts = $this->db->get_where('usr_user', array(
            'USER_NAME' => $email,
            'IS_ACTIVE' => 1
        ));
        foreach ($accounts->result_array() as $account) {
            $stored = $account['U_PASSWORD'];
            if (!$this->matchesPassword($password, $stored)) {
                continue;
            }
            if (password_needs_rehash($stored, PASSWORD_DEFAULT) && $this->validPassword($password)) {
                // Avoid overwriting a concurrent password reset.
                $replacement = $this->hashPassword($password);
                $this->db->where('USER_ID', $account['USER_ID'])
                    ->where('U_PASSWORD', $stored)
                    ->update('usr_user', array('U_PASSWORD' => $replacement));
                $stored = $replacement;
                if ($this->db->affected_rows() !== 1) {
                    return false;
                }
            }
            $account['password_version'] = hash('sha256', $stored);
            unset($account['U_PASSWORD']);
            return $account;
        }
        return false;
    }

    public function matchesPassword($password, $stored)
    {
        if (!is_string($password) || !is_string($stored)) {
            return false;
        }
        if (preg_match('/\A[a-f0-9]{40}\z/i', $stored)) {
            return hash_equals(strtolower($stored), sha1(md5($password)));
        }
        return $this->validPassword($password) && password_verify($password, $stored);
    }

    public function validPassword($password)
    {
        return is_string($password) && $password !== '' && strlen($password) <= 72
            && strpos($password, chr(0)) === false;
    }

    public function hashPassword($password)
    {
        if (!$this->validPassword($password)) {
            show_error('Enter a password of 1 to 72 bytes.', 400);
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        if (!$hash) {
            show_error('Password hashing failed.', 500);
        }
        return $hash;
    }

    //logout
    public function logout()
    {

        $this->session->sess_destroy();

        redirect(base_url());
    }

    //users list
    public function usersList()
    {
        $this->db->select("*");
        $this->db->from("usr_user as u, usr_group as g");
        $this->db->where("u.GROUP_ID = g.GROUP_ID");
        $query = $this->db->get();
        return $query->result();
    }

}
