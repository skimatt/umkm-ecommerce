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
                $this->_set_session_and_redirect($user);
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
        
        // Ambil data user dari client (Data ini sudah diverifikasi Google di client side)
        $google_data = $this->input->post(NULL, TRUE);
        
        // Data yang dibutuhkan
        $google_id = $google_data['google_id'];
        $email = $google_data['email'];
        $name = $google_data['name'];
        $picture = $google_data['picture'];
        
        // 1. Cek berdasarkan Google ID
        $user = $this->db->get_where('users', ['google_id' => $google_id])->row_array();

        if ($user) {
            // User lama (login via Google)
            $this->_set_session_and_redirect($user);
        } else {
            // 2. Cek berdasarkan Email (Mungkin user lama yang baru mau link Google)
            $existing_user = $this->db->get_where('users', ['email' => $email])->row_array();
            
            if ($existing_user) {
                // User lama ditemukan, link Google ID ke akun yang sudah ada
                $this->db->where('id', $existing_user['id'])->update('users', ['google_id' => $google_id, 'profile_picture' => $picture]);
                $this->_set_session_and_redirect($existing_user);
            } else {
                // 3. User baru, buat akun instant (Quick Register)
                $new_user_data = [
                    'username' => $name,
                    'email' => $email,
                    'google_id' => $google_id,
                    'profile_picture' => $picture,
                    'password' => password_hash(bin2hex(random_bytes(10)), PASSWORD_DEFAULT), // Password acak, karena login via Google
                    'role' => 'customer',
                    'created_at' => date('Y-m-d H:i:s')
                ];
                
                $this->db->insert('users', $new_user_data);
                $new_user_data['id'] = $this->db->insert_id();

                $this->_set_session_and_redirect($new_user_data);
            }
        }
        // Memberikan respon JSON success ke AJAX agar browser redirect
        echo json_encode(['success' => true]);
    }
    
    // --- LUPA PASSWORD (Secure Logic) ---
    public function forgot_password() {
        // Logika Lupa Password
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        if ($this->form_validation->run() == false) {
            // Jika form submission tidak valid atau user langsung akses
            $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Email harus diisi dengan benar.</div>');
            redirect('auth/login'); 
        } else {
            $email = $this->input->post('email');
            $user = $this->db->get_where('users', ['email' => $email])->row_array();

            if ($user) {
                // 1. Generate Token & Simpan ke DB
                $token = bin2hex(random_bytes(32));
                $data_token = [
                    'email' => $email, 'token' => $token, 'created_at' => date('Y-m-d H:i:s')
                ];
                
                // Hapus token lama dan simpan yang baru
                $this->db->delete('password_resets', ['email' => $email]);
                $this->db->insert('password_resets', $data_token);

                // 2. Kirim Email
                if ($this->_sendEmail($token, 'forgot', $email)) {
                     $this->session->set_flashdata('message', '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">Cek email Anda untuk link reset password (Cek folder Spam).</div>');
                } else {
                    $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Gagal mengirim email reset password. Pastikan konfigurasi SMTP benar.</div>');
                }
                redirect('auth/login');
            } else {
                $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Email tidak terdaftar!</div>');
                redirect('auth/login');
            }
        }
    }

    // --- PROSES RESET PASSWORD ---
    public function reset_password() {
        $email = $this->input->get('email');
        $token = $this->input->get('token');
        $user = $this->db->get_where('users', ['email' => $email])->row();
        $reset_token = $this->db->get_where('password_resets', ['token' => $token])->row();

        // Cek validitas token & user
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
                // Update Password dan hapus token
                $new_password = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
                $this->db->where('email', $email)->update('users', ['password' => $new_password]);
                $this->db->delete('password_resets', ['email' => $email]); 

                $this->session->set_flashdata('message', '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">Password Anda berhasil diubah! Silakan login.</div>');
                redirect('auth/login');
            }
        } else {
            // Token tidak valid atau sudah kadaluarsa
            $this->session->set_flashdata('message', '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">Token atau Email tidak valid/expired.</div>');
            redirect('auth/login');
        }
    }

    // --- PRIVATE HELPERS ---
    
    // Helper untuk set session dan redirect setelah login/register
    private function _set_session_and_redirect($user) {
        // Menggunakan array atau object, tergantung dari mana data berasal
        $data = [
            'user_id' => $user['id'] ?? $user->id,
            'email'   => $user['email'] ?? $user->email,
            'role'    => $user['role'] ?? $user->role,
            'username'=> $user['username'] ?? $user->username
        ];
        $this->session->set_userdata($data);

        if ($data['role'] == 'admin' || $data['role'] == 'staff') {
            redirect('dashboard');
        } else {
            redirect('home');
        }
    }

    // Helper untuk mengirim email
    private function _sendEmail($token, $type, $email) {
        $this->email->from('no-reply@tokomvp.com', 'TokoMVP System');
        $this->email->to($email);
        $this->email->subject('Reset Password Akun Anda');

        if ($type == 'forgot') {
            $reset_link = base_url('auth/reset_password?email=' . urlencode($email) . '&token=' . $token);
            $message = '
            <h2>Permintaan Reset Password</h2>
            <p>Anda menerima email ini karena kami menerima permintaan reset password untuk akun Anda.</p>
            <p>Silakan klik tombol di bawah ini untuk mengubah password Anda:</p>
            <p><a href="' . $reset_link . '" style="background-color: #0284c7; color: #ffffff; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">Reset Password Saya</a></p>
            <p>Jika Anda tidak merasa mengajukan permintaan ini, Anda dapat mengabaikan email ini.</p>
            ';
            $this->email->message($message);
        }

        if ($this->email->send()) {
            return true;
        } else {
            // Aktifkan baris ini untuk debugging SMTP jika email gagal terkirim:
            // echo $this->email->print_debugger();
            return false;
        }
    }

    // --- LOGOUT ---
    public function logout() {
        $this->session->unset_userdata(['email', 'role', 'user_id', 'username']);
        $this->session->set_flashdata('message', '<div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative mb-4">Anda telah logout.</div>');
        redirect('auth/login');
    }
}