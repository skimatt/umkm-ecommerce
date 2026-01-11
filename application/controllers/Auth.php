<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library(['form_validation', 'email']);
        $this->load->helper(['url', 'form']);
    }

    // --- LOGIC LOGIN & REGISTER (Traditional) ---
    public function index() {
        $this->login();
    }

    public function login() {
        if ($this->session->userdata('email')) {
            redirect('home');
        }

        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Login - TokoMVP';
            $this->load->view('auth/login', $data);
        } else {
            $this->_login_process();
        }
    }

    private function _login_process() {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->db->get_where('users', ['email' => $email])->row_array();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                // 1. Set Session (Sama persis logikanya)
                $this->_set_user_session($user);
                
                // 2. Redirect Manual (PHP)
                $this->_redirect_based_on_role($user['role'] ?? 'customer');
            } else {
                $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Password salah!</div>');
                redirect('auth/login');
            }
        } else {
            $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Email tidak terdaftar!</div>');
            redirect('auth/login');
        }
    }

    public function register() {
        if ($this->session->userdata('email')) {
            redirect('home');
        }
        
        $this->form_validation->set_rules('username', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]', [
            'is_unique' => 'Email ini sudah terdaftar!'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]|matches[pass_conf]', [
            'matches' => 'Password tidak sama!',
            'min_length' => 'Password terlalu pendek!'
        ]);
        $this->form_validation->set_rules('pass_conf', 'Konfirmasi Password', 'required|trim');

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Daftar Akun - TokoMVP';
            $this->load->view('auth/register', $data);
        } else {
            $data = [
                'username'  => htmlspecialchars($this->input->post('username', true)),
                'email'     => htmlspecialchars($this->input->post('email', true)),
                'password'  => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role'      => 'customer',
                'created_at'=> date('Y-m-d H:i:s')
            ];

            $this->db->insert('users', $data);
            $this->session->set_flashdata('message', '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">Akun berhasil dibuat! Silakan login.</div>');
            redirect('auth/login');
        }
    }

    // --- LOGIC GOOGLE AUTH (OAuth) ---
    public function google_auth() {
        // HANYA UNTUK AJAX POST request
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            redirect('auth/login');
        }
        
        // Ambil data user dari client
        $google_data = $this->input->post(NULL, TRUE);
        
        $google_id = $google_data['google_id'];
        $email = $google_data['email'];
        $name = $google_data['name'];
        $picture = $google_data['picture'];
        
        // 1. Cek berdasarkan Google ID
        $user = $this->db->get_where('users', ['google_id' => $google_id])->row_array();

        if ($user) {
            // User lama (login via Google) -> Set Session
            $this->_set_user_session($user);
            
        } else {
            // 2. Cek berdasarkan Email
            $existing_user = $this->db->get_where('users', ['email' => $email])->row_array();
            
            if ($existing_user) {
                // Link Google ID ke akun lama
                $this->db->where('id', $existing_user['id'])->update('users', ['google_id' => $google_id, 'profile_picture' => $picture]);
                
                // Set Session
                $this->_set_user_session($existing_user);
                $user = $existing_user; // Untuk data role di return json
                
            } else {
                // 3. User baru
                $new_user_data = [
                    'username' => $name,
                    'email' => $email,
                    'google_id' => $google_id,
                    'profile_picture' => $picture,
                    'password' => password_hash(bin2hex(random_bytes(10)), PASSWORD_DEFAULT),
                    'role' => 'customer',
                    'created_at' => date('Y-m-d H:i:s')
                ];
                
                $this->db->insert('users', $new_user_data);
                $new_user_data['id'] = $this->db->insert_id();

                // Set Session
                $this->_set_user_session($new_user_data);
                $user = $new_user_data; // Untuk data role di return json
            }
        }

        // --- FIX UTAMA DISINI ---
        // JANGAN redirect() di PHP untuk AJAX.
        // Kirim JSON sukses, biarkan Javascript di frontend yang melakukan window.location.href
        
        $redirect_url = ($user['role'] == 'admin' || $user['role'] == 'staff') ? base_url('dashboard') : base_url('home');

        echo json_encode([
            'success' => true,
            'redirect_url' => $redirect_url
        ]);
    }
    
    // --- LUPA PASSWORD ---
    public function forgot_password() {
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Email harus diisi dengan benar.</div>');
            redirect('auth/login'); 
        } else {
            $email = $this->input->post('email');
            $user = $this->db->get_where('users', ['email' => $email])->row_array();

            if ($user) {
                $token = bin2hex(random_bytes(32));
                $data_token = ['email' => $email, 'token' => $token, 'created_at' => date('Y-m-d H:i:s')];
                
                $this->db->delete('password_resets', ['email' => $email]);
                $this->db->insert('password_resets', $data_token);

                if ($this->_sendEmail($token, 'forgot', $email)) {
                     $this->session->set_flashdata('message', '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">Cek email Anda untuk link reset password.</div>');
                } else {
                    $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Gagal mengirim email reset password.</div>');
                }
                redirect('auth/login');
            } else {
                $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Email tidak terdaftar!</div>');
                redirect('auth/login');
            }
        }
    }

    public function reset_password() {
        $email = $this->input->get('email');
        $token = $this->input->get('token');
        $user = $this->db->get_where('users', ['email' => $email])->row();
        $reset_token = $this->db->get_where('password_resets', ['token' => $token])->row();

        if ($user && $reset_token) {
            $this->form_validation->set_rules('password', 'Password Baru', 'required|trim|min_length[6]|matches[pass_conf]', [
                'matches' => 'Password tidak sama!',
                'min_length' => 'Password terlalu pendek!'
            ]);
            $this->form_validation->set_rules('pass_conf', 'Konfirmasi Password', 'required|trim');

            if ($this->form_validation->run() == FALSE) {
                $data['title'] = 'Reset Password'; $data['email'] = $email; $data['token'] = $token;
                $this->load->view('auth/reset_password', $data);
            } else {
                $new_password = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
                $this->db->where('email', $email)->update('users', ['password' => $new_password]);
                $this->db->delete('password_resets', ['email' => $email]); 

                $this->session->set_flashdata('message', '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">Password berhasil diubah! Silakan login.</div>');
                redirect('auth/login');
            }
        } else {
            $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Token atau Email tidak valid/expired.</div>');
            redirect('auth/login');
        }
    }

    // --- PRIVATE HELPERS (CORE FIX) ---
    
    // 1. Helper murni HANYA setting session (Dipakai Manual & Google)
    private function _set_user_session($user) {
        // Mengantisipasi apakah data berupa array atau object
        $id = is_array($user) ? $user['id'] : $user->id;
        $email = is_array($user) ? $user['email'] : $user->email;
        $role = is_array($user) ? $user['role'] : $user->role;
        $username = is_array($user) ? $user['username'] : $user->username;
        if (isset($this->cart)) {
            $this->cart->destroy(); 
        }
        // -------------------------------

        $data = [
            'user_id' => $id,
            'email'   => $email,
            'role'    => $role,
            'username'=> $username
        ];
        $this->session->set_userdata($data);
    }

    // 2. Helper untuk Redirect (Dipakai HANYA di Manual Login)
    private function _redirect_based_on_role($role) {
        if ($role == 'admin' || $role == 'staff') {
            redirect('dashboard');
        } else {
            redirect('home');
        }
    }

    private function _sendEmail($token, $type, $email) {
        $this->email->from('no-reply@tokomvp.com', 'TokoMVP System');
        $this->email->to($email);
        $this->email->subject('Reset Password');

        if ($type == 'forgot') {
            $reset_link = base_url('auth/reset_password?email=' . urlencode($email) . '&token=' . $token);
            $message = 'Klik link ini untuk reset password: <a href="' . $reset_link . '">Reset Password</a>';
            $this->email->message($message);
        }

        return $this->email->send();
    }

    public function logout() {
        $this->session->unset_userdata(['email', 'role', 'user_id', 'username']);
        $this->session->set_flashdata('message', '<div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative mb-4">Anda telah logout.</div>');
        redirect('auth/login');
    }
}