<?php

/**
 * @property CI_Input $input
 * @property Student_model $Student_model
 * @property CI_Form_validation $form_validation
 * @property CI_Session $session
 */

class Grant_access extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('usr_info')) {
            redirect('login');
        }
        
        $this->load->model('Student_model');
    }

    public function index()
    {
        $data['students'] = $this->Student_model->rows();
        $this->load->view('grant_access/index', $data);
    }
    public function view($student_id = null)
    {
        if (empty($student_id)) {
            show_404();
        }

        $data['student'] = $this->Student_model->row($student_id);
        if (empty($data['student'])) {
            show_404();
        }

        $this->load->view('grant_access/view', $data);
    }

    public function add()
    {
        $generated_student_id = $this->Student_model->generate_student_id();

        $this->form_validation->set_rules('first_name', 'First Name', 'trim|required');
        $this->form_validation->set_rules('last_name', 'Last Name', 'trim|required');
        $this->form_validation->set_rules('birthdate', 'Birthdate', 'trim|required');
        $this->form_validation->set_rules('gender', 'Gender', 'trim|required');
        $this->form_validation->set_rules('grade_level', 'Grade Level', 'trim|required');
        $this->form_validation->set_rules('strand', 'Strand', 'trim|required');
        $this->form_validation->set_rules('section', 'Section', 'trim|required');

        if ($this->form_validation->run() === FALSE) {
            $data['generated_student_id'] = $generated_student_id;
            $this->load->view('grant_access/add', $data);
        } else {
            $data = array(
                'student_id' => $generated_student_id,
                'first_name' => $this->input->post('first_name'),
                'last_name' => $this->input->post('last_name'),
                'middle_name' => $this->input->post('middle_name'),
                'birthdate' => $this->input->post('birthdate'),
                'gender' => $this->input->post('gender'),
                'grade_level' => $this->input->post('grade_level'),
                'strand' => $this->input->post('strand'),
                'section' => $this->input->post('section'),
                'created_by' => 'Admin',
                'date_created' => date('Y-m-d')
            );

            if ($this->Student_model->insert($data)) {
                $this->session->set_flashdata('success', 'Student added successfully!');
                redirect('grant_access');
            } else {
                $this->session->set_flashdata('error', 'Failed to add student.');
                redirect('grant_access/add');
            }
        }
    }

    public function edit($student_id = null)
    {

        if (empty($student_id)) {
            show_404();
        }

        $data['student'] = $this->Student_model->row($student_id);
        if (empty($data['student'])) {
            show_404();
        }

        $this->form_validation->set_rules('first_name', 'First Name', 'trim|required');
        $this->form_validation->set_rules('last_name', 'Last Name', 'trim|required');
        $this->form_validation->set_rules('birthdate', 'Birthdate', 'trim|required');
        $this->form_validation->set_rules('gender', 'Gender', 'trim|required');
        $this->form_validation->set_rules('grade_level', 'Grade Level', 'trim|required');
        $this->form_validation->set_rules('strand', 'Strand', 'trim|required');
        $this->form_validation->set_rules('section', 'Section', 'trim|required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('grant_access/edit', $data);
        } else {
            $update = array(
                'first_name' => $this->input->post('first_name'),
                'last_name' => $this->input->post('last_name'),
                'middle_name' => $this->input->post('middle_name'),
                'birthdate' => $this->input->post('birthdate'),
                'gender' => $this->input->post('gender'),
                'grade_level' => $this->input->post('grade_level'),
                'strand' => $this->input->post('strand'),
                'section' => $this->input->post('section'),
                'edited_by' => 'Admin',
                'date_edited' => date('Y-m-d')
            );

            if ($this->Student_model->update($student_id, $update)) {
                $this->session->set_flashdata('success', 'Student updated successfully!');
                redirect('grant_access');
            } else {
                $this->session->set_flashdata('error', 'Failed to update student.');
                redirect('grant_access/edit/' . $student_id);
            }
        }
    }

    public function delete($student_id = null) {

        $student = $this->Student_model->row($student_id);
        if (empty($student)) {
            show_404();
        }
        
        $update = array(
            'is_deleted' => 1,
            'deleted_by' => 'Admin',
            'date_deleted' => date('Y-m-d H:i:s')
        );
        
        if ($this->Student_model->update($student_id, $update)) {
            $this->session->set_flashdata('success', 'Student deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete student.');
        }
        
        redirect('grant_access');

    }
}