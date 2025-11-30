<?php
session_start();

// Include database configuration
require_once 'config/database.php';

// Include controllers
require_once 'app/controllers/UserController.php';
require_once 'app/controllers/SportActivityController.php';
require_once 'app/controllers/RegistrationController.php';
require_once 'app/controllers/AIController.php';
require_once 'app/controllers/DashboardController.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Helper function to render view with template
function renderWithTemplate($viewPath, $templateType = 'front') {
    ob_start();
    include $viewPath;
    $content = ob_get_clean();
    
    $template = ($templateType === 'back') ? 'app/views/back/template.php' : 'app/views/front/template.php';
    if (file_exists($template)) {
        include $template;
    } else {
        echo $content;
    }
}

// Get the requested URI
$request = $_SERVER['REQUEST_URI'];

// Remove the script name from the path for PHP built-in server
$scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
if ($scriptName != '/' && strpos($request, $scriptName) === 0) {
    $request = substr($request, strlen($scriptName));
}

// Remove query string if present
if (strpos($request, '?') !== false) {
    $request = substr($request, 0, strpos($request, '?'));
}

// Ensure request starts with /
if (empty($request) || $request[0] !== '/') {
    $request = '/' . $request;
}

// Route handling
switch ($request) {
    // Public routes
    case '/':
    case '/login':
        $controller = new UserController($db);
        $controller->loginForm();
        break;
        
    case '/login/process':
        $controller = new UserController($db);
        $controller->login();
        break;
        
    case '/logout':
        $controller = new UserController($db);
        $controller->logout();
        break;
        
    // Admin routes
    case '/admin/dashboard':
        $controller = new DashboardController($db);
        $controller->adminDashboard();
        break;
        
    case '/admin/users':
        $controller = new UserController($db);
        $controller->listUsers();
        break;
        
    case '/admin/users/create':
        $controller = new UserController($db);
        $controller->createUserForm();
        break;
        
    case '/admin/users/create/process':
        $controller = new UserController($db);
        $controller->createUser();
        break;
        
    case '/admin/users/edit':
        if (isset($_GET['id'])) {
            $controller = new UserController($db);
            $controller->editUserForm($_GET['id']);
        } else {
            header("Location: /admin/users");
            exit();
        }
        break;
        
    case '/admin/users/update':
        if (isset($_GET['id'])) {
            $controller = new UserController($db);
            $controller->updateUser($_GET['id']);
        } else {
            header("Location: /admin/users");
            exit();
        }
        break;
        
    case '/admin/users/delete':
        if (isset($_GET['id'])) {
            $controller = new UserController($db);
            $controller->deleteUser($_GET['id']);
        } else {
            header("Location: /admin/users");
            exit();
        }
        break;
        
    case '/admin/activities':
        $controller = new SportActivityController($db);
        $controller->listActivities();
        break;
        
    case '/admin/activities/create':
        $controller = new SportActivityController($db);
        $controller->createActivityForm();
        break;
        
    case '/admin/activities/create/process':
        $controller = new SportActivityController($db);
        $controller->createActivity();
        break;
        
    case '/admin/activities/edit':
        if (isset($_GET['id'])) {
            $controller = new SportActivityController($db);
            $controller->editActivityForm($_GET['id']);
        } else {
            header("Location: /admin/activities");
            exit();
        }
        break;
        
    case '/admin/activities/update':
        if (isset($_GET['id'])) {
            $controller = new SportActivityController($db);
            $controller->updateActivity($_GET['id']);
        } else {
            header("Location: /admin/activities");
            exit();
        }
        break;
        
    case '/admin/activities/delete':
        if (isset($_GET['id'])) {
            $controller = new SportActivityController($db);
            $controller->deleteActivity($_GET['id']);
        } else {
            header("Location: /admin/activities");
            exit();
        }
        break;
        
    case '/admin/registrations/view':
        if (isset($_GET['activity_id'])) {
            $controller = new RegistrationController($db);
            $controller->viewAllRegistrations($_GET['activity_id']);
        } else {
            header("Location: /admin/activities");
            exit();
        }
        break;
        
    case '/admin/reports':
        $controller = new DashboardController($db);
        $controller->analysisReport();
        break;
        
    case '/admin/api/statistics':
        $controller = new DashboardController($db);
        $controller->getStatisticsAPI();
        break;
        
    // Coach routes
    case '/coach/dashboard':
        // Check if user is coach
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'coach') {
            header("Location: /login");
            exit();
        }
        renderWithTemplate('app/views/front/coach_dashboard.php', 'front');
        break;
        
    case '/coach/activities':
        $controller = new SportActivityController($db);
        $controller->listActivities();
        break;
        
    case '/coach/activities/create':
        $controller = new SportActivityController($db);
        $controller->createActivityForm();
        break;
        
    case '/coach/activities/create/process':
        $controller = new SportActivityController($db);
        $controller->createActivity();
        break;
        
    case '/coach/activities/edit':
        if (isset($_GET['id'])) {
            $controller = new SportActivityController($db);
            $controller->editActivityForm($_GET['id']);
        } else {
            header("Location: /coach/activities");
            exit();
        }
        break;
        
    case '/coach/activities/update':
        if (isset($_GET['id'])) {
            $controller = new SportActivityController($db);
            $controller->updateActivity($_GET['id']);
        } else {
            header("Location: /coach/activities");
            exit();
        }
        break;
        
    case '/coach/activities/delete':
        if (isset($_GET['id'])) {
            $controller = new SportActivityController($db);
            $controller->deleteActivity($_GET['id']);
        } else {
            header("Location: /coach/activities");
            exit();
        }
        break;
        
    case '/coach/registrations/view':
        if (isset($_GET['activity_id'])) {
            $controller = new RegistrationController($db);
            $controller->viewActivityRegistrations($_GET['activity_id']);
        } else {
            // Show coach's activities
            $activityController = new SportActivityController($db);
            $activityController->listActivities();
        }
        break;
        
    // Member routes
    case '/member/dashboard':
        // Check if user is member
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'member') {
            header("Location: /login");
            exit();
        }
        renderWithTemplate('app/views/front/member_dashboard.php', 'front');
        break;
        
    case '/member/activities':
        $controller = new SportActivityController($db);
        $controller->viewActivities();
        break;
        
    case '/member/activities/detail':
        if (isset($_GET['activity_id'])) {
            $controller = new SportActivityController($db);
            $controller->viewActivityDetail($_GET['activity_id']);
        } else {
            header("Location: /member/activities");
            exit();
        }
        break;
        
    case '/member/activities/register':
        if (isset($_GET['activity_id'])) {
            $controller = new RegistrationController($db);
            $controller->register($_GET['activity_id']);
        } else {
            header("Location: /member/activities");
            exit();
        }
        break;
        
    case '/member/activities/cancel':
        if (isset($_GET['activity_id'])) {
            $controller = new RegistrationController($db);
            $controller->cancelRegistration($_GET['activity_id']);
        } else {
            header("Location: /member/activities");
            exit();
        }
        break;
        
    case '/member/registrations':
        $controller = new RegistrationController($db);
        $controller->viewMyRegistrations();
        break;
        
    // AI Routes
    case '/ai/chat':
        $controller = new AIController($db);
        $controller->chat();
        break;
        
    case '/ai/generate-description':
        $controller = new AIController($db);
        $controller->generateDescription();
        break;
        
    case '/ai/recommendations':
        $controller = new AIController($db);
        $controller->getRecommendations();
        break;
        
    // Default route
    default:
        // If user is logged in, redirect to appropriate dashboard
        if (isset($_SESSION['user_role'])) {
            if ($_SESSION['user_role'] === 'admin') {
                header("Location: /admin/dashboard");
            } elseif ($_SESSION['user_role'] === 'coach') {
                header("Location: /coach/dashboard");
            } else {
                header("Location: /member/dashboard");
            }
        } else {
            header("Location: /login");
        }
        exit();
}
?>