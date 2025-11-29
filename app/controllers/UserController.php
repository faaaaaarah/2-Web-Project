<?php
require_once 'Controller.php';
require_once 'app/models/User.php';

class UserController extends Controller {
    
    public function __construct($db) {
        parent::__construct($db);
    }
    
    // Show login form
    public function loginForm() {
        // If already logged in, redirect to appropriate dashboard
        if ($this->isLoggedIn()) {
            if ($_SESSION['user_role'] === 'admin') {
                $this->redirect('/admin/dashboard');
            } elseif ($_SESSION['user_role'] === 'coach') {
                $this->redirect('/coach/dashboard');
            } else {
                $this->redirect('/member/dashboard');
            }
        }
        
        $this->render('front/login');
    }
    
    // Process login
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $this->sanitizeInput($_POST['email']);
            $password = $_POST['password'];
            
            // Check if database connection is available
            if (!$this->db) {
                $error = "Database connection error. Please check your database configuration.";
                $this->render('front/login', ['error' => $error]);
                return;
            }
            
            $user = new User($this->db);
            $userData = $user->getUserByEmail($email);
            
            if ($userData) {
                if (password_verify($password, $userData['password'])) {
                    // Set session variables
                    $_SESSION['user_id'] = $userData['id'];
                    $_SESSION['user_name'] = $userData['name'];
                    $_SESSION['user_role'] = $userData['role'];
                    
                    // Redirect based on role
                    if ($userData['role'] === 'admin') {
                        $this->redirect('/admin/dashboard');
                    } elseif ($userData['role'] === 'coach') {
                        $this->redirect('/coach/dashboard');
                    } else {
                        $this->redirect('/member/dashboard');
                    }
                    return;
                }
            }
            
            // Invalid credentials
            $error = "Invalid email or password";
            $this->render('front/login', ['error' => $error]);
        } else {
            $this->loginForm();
        }
    }
    
    // Logout
    public function logout() {
        session_destroy();
        $this->redirect('/login');
    }
    
    // Admin: List all users
    public function listUsers() {
        if (!$this->checkRole('admin')) return;
        
        $user = new User($this->db);
        $stmt = $user->getAllUsers();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $this->render('back/users/list', ['users' => $users]);
    }
    
    // Admin: Show create user form
    public function createUserForm() {
        if (!$this->checkRole('admin')) return;
        
        $this->render('back/users/create');
    }
    
    // Admin: Create user
    public function createUser() {
        if (!$this->checkRole('admin')) return;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = new User($this->db);
            $user->name = $this->sanitizeInput($_POST['name']);
            $user->email = $this->sanitizeInput($_POST['email']);
            $user->password = $_POST['password'];
            $user->role = $this->sanitizeInput($_POST['role']);
            
            // Validation
            $errors = [];
            if (empty($user->name)) {
                $errors[] = "Name is required";
            }
            if (empty($user->email)) {
                $errors[] = "Email is required";
            } elseif (!filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Invalid email format";
            }
            if (empty($user->password)) {
                $errors[] = "Password is required";
            } elseif (strlen($user->password) < 6) {
                $errors[] = "Password must be at least 6 characters";
            }
            if (empty($user->role)) {
                $errors[] = "Role is required";
            }
            
            // Check if email already exists
            if (empty($errors)) {
                $existingUser = $user->getUserByEmail($user->email);
                if ($existingUser) {
                    $errors[] = "Email already exists";
                }
            }
            
            if (empty($errors)) {
                if ($user->create()) {
                    $success = "User created successfully";
                    $this->render('back/users/create', ['success' => $success]);
                } else {
                    $error = "Failed to create user";
                    $this->render('back/users/create', ['error' => $error]);
                }
            } else {
                $this->render('back/users/create', ['errors' => $errors]);
            }
        } else {
            $this->createUserForm();
        }
    }
    
    // Admin: Show edit user form
    public function editUserForm($id) {
        if (!$this->checkRole('admin')) return;
        
        $user = new User($this->db);
        $userData = $user->getById($id);
        
        if (!$userData) {
            $error = "User not found";
            $this->render('back/users/list', ['error' => $error]);
            return;
        }
        
        $this->render('back/users/edit', ['user' => $userData]);
    }
    
    // Admin: Update user
    public function updateUser($id) {
        if (!$this->checkRole('admin')) return;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = new User($this->db);
            $user->id = $id;
            $user->name = $this->sanitizeInput($_POST['name']);
            $user->email = $this->sanitizeInput($_POST['email']);
            $user->role = $this->sanitizeInput($_POST['role']);
            
            // Only update password if provided
            if (!empty($_POST['password'])) {
                $user->password = $_POST['password'];
            }
            
            // Validation
            $errors = [];
            if (empty($user->name)) {
                $errors[] = "Name is required";
            }
            if (empty($user->email)) {
                $errors[] = "Email is required";
            } elseif (!filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Invalid email format";
            }
            if (empty($user->role)) {
                $errors[] = "Role is required";
            }
            
            if (empty($errors)) {
                if ($user->update()) {
                    $success = "User updated successfully";
                    $userData = $user->getById($id);
                    $this->render('back/users/edit', ['user' => $userData, 'success' => $success]);
                } else {
                    $error = "Failed to update user";
                    $userData = $user->getById($id);
                    $this->render('back/users/edit', ['user' => $userData, 'error' => $error]);
                }
            } else {
                $userData = $user->getById($id);
                $this->render('back/users/edit', ['user' => $userData, 'errors' => $errors]);
            }
        } else {
            $this->editUserForm($id);
        }
    }
    
    // Admin: Delete user
    public function deleteUser($id) {
        if (!$this->checkRole('admin')) return;
        
        // Prevent deleting oneself
        if ($id == $this->getCurrentUserId()) {
            $error = "You cannot delete yourself";
            $user = new User($this->db);
            $stmt = $user->getAllUsers();
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $this->render('back/users/list', ['users' => $users, 'error' => $error]);
            return;
        }
        
        $user = new User($this->db);
        if ($user->delete($id)) {
            $success = "User deleted successfully";
        } else {
            $error = "Failed to delete user";
        }
        
        // Refresh the user list
        $stmt = $user->getAllUsers();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (isset($success)) {
            $this->render('back/users/list', ['users' => $users, 'success' => $success]);
        } else {
            $this->render('back/users/list', ['users' => $users, 'error' => $error]);
        }
    }
}
?>