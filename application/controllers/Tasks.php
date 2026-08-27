<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tasks extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('index.php/auth/login');
        }
        $this->load->model('Task_model');
        $this->load->model('User_model');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));
    }

    /**
     * Task list
     */
    public function index() {
        $data['title'] = 'Tasks - GUL GOATRY FARMING';
        $data['page_title'] = 'Tasks';
        $data['page_subtitle'] = 'Manage farm tasks';
        $data['tasks'] = $this->Task_model->get_all_tasks();
        $data['stats'] = $this->Task_model->get_task_stats();
        $data['users'] = $this->User_model->get_active_users();
        
        $data['content'] = $this->load->view('tasks/index', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Add task
     */
    public function add() {
        $data['title'] = 'Add Task - GUL GOATRY FARMING';
        $data['page_title'] = 'Add Task';
        $data['page_subtitle'] = 'Create new task';
        $data['users'] = $this->User_model->get_active_users();
        $data['task_types'] = array('feeding', 'milking', 'cleaning', 'medical', 'maintenance', 'other');
        $data['priorities'] = array('low', 'medium', 'high', 'urgent');

        $this->form_validation->set_rules('task_title', 'Task Title', 'required');
        $this->form_validation->set_rules('assigned_to', 'Assigned To', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('tasks/add', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $task_data = array(
                'task_title' => $this->input->post('task_title'),
                'task_description' => $this->input->post('task_description'),
                'task_type' => $this->input->post('task_type'),
                'assigned_to' => $this->input->post('assigned_to'),
                'assigned_by' => $this->session->userdata('user_id'),
                'priority' => $this->input->post('priority'),
                'due_date' => $this->input->post('due_date'),
                'status' => 'pending',
                'notes' => $this->input->post('notes')
            );

            if ($this->Task_model->add_task($task_data)) {
                $this->session->set_flashdata('success', 'Task created successfully!');
                redirect('index.php/tasks');
            } else {
                $this->session->set_flashdata('error', 'Failed to create task!');
                redirect('index.php/tasks/add');
            }
        }
    }

    /**
     * Edit task
     */
    public function edit($id) {
        $data['title'] = 'Edit Task - GUL GOATRY FARMING';
        $data['page_title'] = 'Edit Task';
        $data['page_subtitle'] = 'Update task details';
        $data['task'] = $this->Task_model->get_task($id);
        $data['users'] = $this->User_model->get_active_users();
        $data['task_types'] = array('feeding', 'milking', 'cleaning', 'medical', 'maintenance', 'other');
        $data['priorities'] = array('low', 'medium', 'high', 'urgent');

        if (!$data['task']) {
            show_404();
        }

        $this->form_validation->set_rules('task_title', 'Task Title', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('tasks/edit', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $task_data = array(
                'task_title' => $this->input->post('task_title'),
                'task_description' => $this->input->post('task_description'),
                'task_type' => $this->input->post('task_type'),
                'assigned_to' => $this->input->post('assigned_to'),
                'priority' => $this->input->post('priority'),
                'due_date' => $this->input->post('due_date'),
                'status' => $this->input->post('status'),
                'notes' => $this->input->post('notes')
            );

            if ($this->Task_model->update_task($id, $task_data)) {
                $this->session->set_flashdata('success', 'Task updated successfully!');
                redirect('index.php/tasks');
            } else {
                $this->session->set_flashdata('error', 'Failed to update task!');
                redirect('index.php/tasks/edit/' . $id);
            }
        }
    }

    /**
     * Delete task
     */
    public function delete($id) {
        if ($this->Task_model->delete_task($id)) {
            $this->session->set_flashdata('success', 'Task deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete task!');
        }
        redirect('index.php/tasks');
    }

    /**
     * View task
     */
    public function view($id) {
        $data['title'] = 'Task Details - GUL GOATRY FARMING';
        $data['page_title'] = 'Task Details';
        $data['page_subtitle'] = 'View task information';
        $data['task'] = $this->Task_model->get_task($id);
        
        if (!$data['task']) {
            show_404();
        }

        $data['content'] = $this->load->view('tasks/view', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Update task status
     */
    public function update_status($id, $status) {
        if ($this->Task_model->update_status($id, $status)) {
            $this->session->set_flashdata('success', 'Task status updated!');
        } else {
            $this->session->set_flashdata('error', 'Failed to update status!');
        }
        redirect('index.php/tasks');
    }

    /**
     * My tasks
     */
    public function my_tasks() {
        $data['title'] = 'My Tasks - GUL GOATRY FARMING';
        $data['page_title'] = 'My Tasks';
        $data['page_subtitle'] = 'Tasks assigned to me';
        $data['tasks'] = $this->Task_model->get_tasks_by_user($this->session->userdata('user_id'));
        
        $data['content'] = $this->load->view('tasks/my_tasks', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Overdue tasks
     */
    public function overdue() {
        $data['title'] = 'Overdue Tasks - GUL GOATRY FARMING';
        $data['page_title'] = 'Overdue Tasks';
        $data['page_subtitle'] = 'Tasks past due date';
        $data['tasks'] = $this->Task_model->get_overdue_tasks();
        
        $data['content'] = $this->load->view('tasks/overdue', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Urgent tasks
     */
    public function urgent() {
        $data['title'] = 'Urgent Tasks - GUL GOATRY FARMING';
        $data['page_title'] = 'Urgent Tasks';
        $data['page_subtitle'] = 'High priority tasks';
        $data['tasks'] = $this->Task_model->get_urgent_tasks();
        
        $data['content'] = $this->load->view('tasks/urgent', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Filter by priority
     */
    public function priority($priority) {
        $data['title'] = ucfirst($priority) . ' Priority Tasks - GUL GOATRY FARMING';
        $data['page_title'] = ucfirst($priority) . ' Priority Tasks';
        $data['page_subtitle'] = 'Filtered by priority';
        $data['tasks'] = $this->Task_model->get_tasks_by_priority($priority);
        $data['priority'] = $priority;
        
        $data['content'] = $this->load->view('tasks/priority', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }
}