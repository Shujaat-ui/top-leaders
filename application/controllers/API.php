<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;

class API extends CI_Controller {

    private $jwt_key = "TOP_LEADERS_SUPER_SECRET_KEY_2025_32CHARS_LONG"; // Change to a strong key

    public function __construct()
    {
        parent::__construct();

        // CORS & JSON headers
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization");
        header("Content-Type: application/json");

        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            exit(0);
        }

        $this->load->model('User_model');
         $this->load->model('Notice_model'); // ✅ ADD
    }

    // Test API
    public function index()
    {
        echo json_encode([
            'status' => true,
            'message' => 'API is working',
            'data' => [
                'name' => 'CodeIgniter API',
                'version' => '1.0'
            ]
        ]);
    }

    // Signup API
    public function signup()
    {
        $input = json_decode($this->input->raw_input_stream, true);

        $full_name = $input['full_name'] ?? $this->input->post('full_name');
        $email     = $input['email'] ?? $this->input->post('email');
        $password  = $input['password'] ?? $this->input->post('password');

        if (empty($full_name) || empty($email) || empty($password)) {
            echo json_encode([
                'status' => false,
                'message' => 'All fields are required'
            ]);
            return;
        }

        if ($this->User_model->check_email($email)) {
            echo json_encode([
                'status' => false,
                'message' => 'Email already registered'
            ]);
            return;
        }

        $data = [
            'full_name' => $full_name,
            'email'     => $email,
            'password'  => password_hash($password, PASSWORD_BCRYPT)
        ];

        if ($this->User_model->insert_user($data)) {
            echo json_encode([
                'status' => true,
                'message' => 'Signup successful'
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Signup failed'
            ]);
        }
    }

    // Login API with JWT
    public function login()
    {
        $input = json_decode($this->input->raw_input_stream, true);

        $email = $input['email'] ?? $this->input->post('email');
        $password = $input['password'] ?? $this->input->post('password');

        if (empty($email) || empty($password)) {
            echo json_encode([
                'status' => false,
                'message' => 'Email and password are required'
            ]);
            return;
        }

        $user = $this->User_model->get_user_by_email($email);

        if (!$user || !password_verify($password, $user['password'])) {
            echo json_encode([
                'status' => false,
                'message' => 'Invalid email or password'
            ]);
            return;
        }

        // JWT payload
        $payload = [
            'iss' => "http://localhost",
            'aud' => "http://localhost",
            'iat' => time(),
            'exp' => time() + (24*60*60), // 24 hours
            'data' => [
                'id' => $user['id'],
                'full_name' => $user['full_name'],
                'email' => $user['email']
            ]
        ];

        $jwt = JWT::encode($payload, $this->jwt_key, 'HS256');

        echo json_encode([
            'status' => true,
            'message' => 'Login successful',
            'token' => $jwt,
            'user' => [
                'id' => $user['id'],
                'full_name' => $user['full_name'],
                'email' => $user['email']
            ]
        ]);
    }
    public function profile_data()
{
    // 🔐 1. Authorization header lo
    $headers = $this->input->request_headers();

    if (!isset($headers['Authorization'])) {
        echo json_encode([
            'status' => false,
            'message' => 'Authorization token missing'
        ]);
        return;
    }

    $token = str_replace('Bearer ', '', $headers['Authorization']);

    // 🔐 2. JWT verify
    try {
        $decoded = JWT::decode($token, new Key($this->jwt_key, 'HS256'));
        $user_id = $decoded->data->id;
    } catch (Exception $e) {
        echo json_encode([
            'status' => false,
            'message' => 'Invalid or expired token'
        ]);
        return;
    }

    // 📦 3. User data DB se lo
    $user = $this->User_model->get_profile_by_id($user_id);

    if (!$user) {
        echo json_encode([
            'status' => false,
            'message' => 'User not found'
        ]);
        return;
    }

    // 🖼 4. Profile image URL fix 
    if (!empty($user['profile_image'])) {
        $user['profile_image'] = base_url('uploads/profile/' . $user['profile_image']);
    } else {
        $user['profile_image'] = null;
    }

    // ✅ 5. Success response
    echo json_encode([
        'status' => true,
        'message' => 'Profile fetched successfully',
        'data' => $user
    ]);
}


public function notices()
{
    // 🔐 Authorization header
    $headers = $this->input->request_headers();

    if (!isset($headers['Authorization'])) {
        echo json_encode([
            'status' => false,
            'message' => 'Authorization token missing'
        ]);
        return;
    }

    $token = str_replace('Bearer ', '', $headers['Authorization']);

    // 🔐 JWT verify
    try {
        $decoded = JWT::decode($token, new Key($this->jwt_key, 'HS256'));
        $user_id = $decoded->data->id;
    } catch (Exception $e) {
        echo json_encode([
            'status' => false,
            'message' => 'Invalid or expired token'
        ]);
        return;
    }

    // 📦 Notices DB se lo
    $notices = $this->Notice_model->get_active_notices();

    // 📄 PDF full URL banao
    foreach ($notices as &$n) {
        if (!empty($n->pdf_file)) {
            $n->pdf_url = base_url('assets/uploads/notices/' . $n->pdf_file);
        } else {
            $n->pdf_url = null;
        }
    }

    echo json_encode([
        'status' => true,
        'message' => 'Notices fetched successfully',
        'data' => $notices
    ]);
}

public function notes()
{
    $headers = $this->input->request_headers();

    if (!isset($headers['Authorization'])) {
        echo json_encode([
            'status' => false,
            'message' => 'Authorization token missing'
        ]);
        return;
    }

    $token = str_replace('Bearer ', '', $headers['Authorization']);

    try {
        $decoded = JWT::decode($token, new Key($this->jwt_key, 'HS256'));
        $user_id = $decoded->data->id;
    } catch (Exception $e) {
        echo json_encode([
            'status' => false,
            'message' => 'Invalid or expired token'
        ]);
        return;
    }

    // 👤 Student profile (class nikalne ke liye)
    $user = $this->User_model->get_profile_by_id($user_id);

    if (!$user) {
        echo json_encode([
            'status' => false,
            'message' => 'User not found'
        ]);
        return;
    }

    $class      = $user['class']; // 11 / 12
    $subject_id = $this->input->get('subject_id');
    $lecture_id = $this->input->get('lecture_id');

    // 📚 Notes fetch (Notice_model se)
    $notes = $this->Notice_model->get_notes($class, $subject_id, $lecture_id);

    foreach ($notes as &$n) {
        $n->pdf_url = base_url('assets/uploads/notes/' . $n->pdf_file);
    }

    echo json_encode([
        'status' => true,
        'message' => 'Notes fetched successfully',
        'data' => $notes
    ]);
}


}
