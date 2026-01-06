<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Web extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper(['url','form']);
    }

    public function index()
    {
        $this->load->view('layout/header');
        $this->load->view('home');
        $this->load->view('layout/footer');
    }

    public function set_session()
{
    $input = json_decode($this->input->raw_input_stream, true);

    if (!isset($input['user'])) {
        echo json_encode(['status' => false]);
        return;
    }

    $this->session->set_userdata([
        'user_id'   => $input['user']['id'],
        'full_name' => $input['user']['full_name'],
        'email'     => $input['user']['email']
    ]);

    echo json_encode(['status' => true]);
}

  public function login()
{
    if ($this->input->method() === 'post') {

        $payload = [
            'email'    => $this->input->post('email'),
            'password' => $this->input->post('password')
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, base_url('index.php/API/login'));
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        if (!$result || $result['status'] === false) {
            $this->session->set_flashdata(
                'error',
                $result['message'] ?? 'Invalid login credentials'
            );
            redirect('login');
        }

        // ✅ LOGIN SUCCESS (session set)
        $this->session->set_userdata([
            'user_id' => $result['user']['id'],
            'name'    => $result['user']['full_name'],
            'email'   => $result['user']['email']
        ]);

        redirect('dashboard');
    }

    // GET request
    $this->load->view('layout/header');
    $this->load->view('login');
    $this->load->view('layout/footer');
}


public function signup()
{
    if ($this->input->method() === 'post') {

        $postData = [
            'full_name' => $this->input->post('full_name'),
            'email'     => $this->input->post('email'),
            'password'  => $this->input->post('password'),
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, base_url('index.php/API/signup'));
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        if (!$result || isset($result['status']) && $result['status'] == false) {
            $this->session->set_flashdata(
                'error',
                $result['message'] ?? 'Signup failed'
            );
            redirect('signup');
        }

        $this->session->set_flashdata(
            'success',
            'Account created successfully. Please login.'
        );
        redirect('login');
    }

    // GET request
    $this->load->view('layout/header');
    $this->load->view('signup');
    $this->load->view('layout/footer');
}

    public function dashboard()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('web/login');
        }

        $this->load->view('layout/header');
        $this->load->view('dashboard');
        $this->load->view('layout/footer');
    }

       public function show_lecture()
    {
        
        if (!$this->session->userdata('user_id')) {
            redirect('web/login');
        }
        $this->load->view('layout/header');
        $this->load->view('lectures/show_lecture');
        $this->load->view('layout/footer');

    }

         public function notes()
    {
        
        if (!$this->session->userdata('user_id')) {
            redirect('web/login');
        }
        $this->load->view('layout/header');
        $this->load->view('Notes/show_notes');
        $this->load->view('layout/footer');

    }

      public function notice()
    {
        
        if (!$this->session->userdata('user_id')) {
            redirect('web/login');
        }
        $this->load->view('layout/header');
        $this->load->view('Notice/show_notices');
        $this->load->view('layout/footer');
    }

      public function timetable()
    {
        
        if (!$this->session->userdata('user_id')) {
            redirect('web/login');
        }
        $this->load->view('layout/header');
        $this->load->view('timetable/timetable');
        $this->load->view('layout/footer');

    }

      public function show_ph_video()
    {
        
        if (!$this->session->userdata('user_id')) {
            redirect('web/login');
        }
        $this->load->view('layout/header');
        $this->load->view('lectures/physics/show_lecture_video');
        $this->load->view('layout/footer');

    }

      public function show_ch_video()
    {
        
        if (!$this->session->userdata('user_id')) {
            redirect('web/login');
        }
        $this->load->view('layout/header');
        $this->load->view('lectures/chemistry/show_lecture_video');
        $this->load->view('layout/footer');

    }

      public function show_math_video()
    {
        
        if (!$this->session->userdata('user_id')) {
            redirect('web/login');
        }
        $this->load->view('layout/header');
        $this->load->view('lectures/math/show_lecture_video');
        $this->load->view('layout/footer');

    }  public function show_bot_video()
    {
        
        if (!$this->session->userdata('user_id')) {
            redirect('web/login');
        }
        $this->load->view('layout/header');
        $this->load->view('lectures/biology/show_lecture_video_bot');
        $this->load->view('layout/footer');

    }
     public function show_zoo_video()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('web/login');
        }
        $this->load->view('layout/header');
        $this->load->view('lectures/physics/show_lecture_video_zoo');
        $this->load->view('layout/footer');

    }

         public function show_test()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('web/login');
        }
        $this->load->view('layout/header');
        $this->load->view('test/show_test');
        $this->load->view('layout/footer');
    }

         public function show_academic()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('web/login');
        }
        $this->load->view('layout/header');
        $this->load->view('test/show_academic');
        $this->load->view('layout/footer');

    }

         public function show_entrance()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('web/login');
        }
        $this->load->view('layout/header');
        $this->load->view('test/show_test');
        $this->load->view('layout/footer');
    }

      public function show_feedback()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('web/login');
        }
        $this->load->view('layout/header');
        $this->load->view('feedback/feedback');
        $this->load->view('layout/footer');
    }

 public function show_chat()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('web/login');
        }
        $this->load->view('layout/header');
        $this->load->view('chat/chat');
        $this->load->view('layout/footer');
    }


    public function logout()
    {
        $this->session->sess_destroy();
        redirect('web/login');
    }
}
