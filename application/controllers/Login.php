<?php

/**
 * @property CI_Input $input
 * @property Login_model $Login_model
 * @property CI_Form_validation $form_validation
 * @property CI_Session $session
 * @property CI_Loader $load
 * @property Student_model $Student_model
 */

class Login extends CI_Controller
{
    public function __construct()
    {
        
        parent::__construct();
        $this->load->model('Login_model');
    }

    public function index()
    {
        $this->load->view('login/index');
    }


    public function login()
    {
        $this->form_validation->set_rules('username', 'Username', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

        if ($this->form_validation->run()) {

            $data = array(
                'username' => $this->input->post('username'),
                'password' => $this->input->post('password'),  // Use actual password from form
                'is_deleted' => 0,
            );

            $result = $this->Login_model->login($data);

            if ($result) {
                $this->session->set_userdata('usr_info', $result);
                redirect('grant_access/index');
            } else {
                $this->session->set_flashdata('error', 'Invalid username or password.');
                redirect('login');
            }
        } else {
            // Validation failed, reload the login form
            $this->load->view('login/index');
        }
    }

    public function edit($id)
    {

    }
}
