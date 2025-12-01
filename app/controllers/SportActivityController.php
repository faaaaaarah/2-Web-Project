<?php
require_once 'Controller.php';
require_once 'app/models/SportActivity.php';
require_once 'app/models/User.php';
require_once 'app/models/Registration.php';

class SportActivityController extends Controller {
    
    public function __construct($db) {
        parent::__construct($db);
    }
    
    // Admin & Coach: List all activities
    public function listActivities() {
        if (!$this->isLoggedIn()) {
            $this->redirect('/login');
            return;
        }
        
        $activity = new SportActivity($this->db);
        $stmt = $activity->getAllWithCoach();
        $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $role = $this->getCurrentUserRole();
        if ($role === 'admin') {
            $this->render('back/activities/list', ['activities' => $activities]);
        } else {
            $this->render('front/activities/list', ['activities' => $activities]);
        }
    }
    
    // Admin & Coach: Show create activity form
    public function createActivityForm() {
        $role = $this->getCurrentUserRole();
        if ($role !== 'admin' && $role !== 'coach') {
            $this->redirect('/login');
            return;
        }
        
        // Get coaches for the dropdown
        $user = new User($this->db);
        $stmt = $user->getUsersByRole('coach');
        $coaches = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if ($role === 'admin') {
            $this->render('back/activities/create', ['coaches' => $coaches]);
        } else {
            $this->render('front/activities/create', ['coaches' => $coaches]);
        }
    }
    
    // Admin & Coach: Create activity
    public function createActivity() {
        $role = $this->getCurrentUserRole();
        if ($role !== 'admin' && $role !== 'coach') {
            $this->redirect('/login');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $activity = new SportActivity($this->db);
            $activity->name = $this->sanitizeInput($_POST['name']);
            $activity->description = $this->sanitizeInput($_POST['description']);
            $activity->schedule = $this->sanitizeInput($_POST['schedule']);
            $activity->capacity = $this->sanitizeInput($_POST['capacity']);
            
            // For coaches, set their own ID as coach_id
            if ($role === 'coach') {
                $activity->coach_id = $this->getCurrentUserId();
            } else {
                $activity->coach_id = $this->sanitizeInput($_POST['coach_id']);
            }
            
            // Validation
            $errors = [];
            if (empty($activity->name)) {
                $errors[] = "Activity name is required";
            }
            if (empty($activity->description)) {
                $errors[] = "Description is required";
            }
            if (empty($activity->schedule)) {
                $errors[] = "Schedule is required";
            } else {
                // Validate that the schedule date is not in the past
                $scheduleDate = strtotime($activity->schedule);
                $currentDate = strtotime(date('Y-m-d'));
                if ($scheduleDate < $currentDate) {
                    $errors[] = "Schedule date cannot be in the past";
                }
            }
            if (empty($activity->capacity)) {
                $errors[] = "Capacity is required";
            } elseif (!is_numeric($activity->capacity) || $activity->capacity <= 0) {
                $errors[] = "Capacity must be a positive number";
            }
            if (empty($activity->coach_id)) {
                $errors[] = "Coach is required";
            }
            
            if (empty($errors)) {
                if ($activity->create()) {
                    $success = "Activity created successfully";
                } else {
                    $error = "Failed to create activity";
                }
            }
            
            // Get coaches for the dropdown
            $user = new User($this->db);
            $stmt = $user->getUsersByRole('coach');
            $coaches = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if ($role === 'admin') {
                if (isset($success)) {
                    $this->render('back/activities/create', ['coaches' => $coaches, 'success' => $success]);
                } elseif (isset($error)) {
                    $this->render('back/activities/create', ['coaches' => $coaches, 'error' => $error]);
                } else {
                    $this->render('back/activities/create', ['coaches' => $coaches, 'errors' => $errors]);
                }
            } else {
                if (isset($success)) {
                    $this->render('front/activities/create', ['coaches' => $coaches, 'success' => $success]);
                } elseif (isset($error)) {
                    $this->render('front/activities/create', ['coaches' => $coaches, 'error' => $error]);
                } else {
                    $this->render('front/activities/create', ['coaches' => $coaches, 'errors' => $errors]);
                }
            }
        } else {
            $this->createActivityForm();
        }
    }
    
    // Admin & Coach: Show edit activity form
    public function editActivityForm($id) {
        $role = $this->getCurrentUserRole();
        if ($role !== 'admin' && $role !== 'coach') {
            $this->redirect('/login');
            return;
        }
        
        $activity = new SportActivity($this->db);
        $activityData = $activity->getByIdWithCoach($id);
        
        if (!$activityData) {
            $error = "Activity not found";
            if ($role === 'admin') {
                $this->render('back/activities/list', ['error' => $error]);
            } else {
                $this->render('front/activities/list', ['error' => $error]);
            }
            return;
        }
        
        // Check if coach is authorized to edit this activity
        if ($role === 'coach' && $activityData['coach_id'] != $this->getCurrentUserId()) {
            $error = "You are not authorized to edit this activity";
            $this->render('front/activities/list', ['error' => $error]);
            return;
        }
        
        // Get coaches for the dropdown
        $user = new User($this->db);
        $stmt = $user->getUsersByRole('coach');
        $coaches = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if ($role === 'admin') {
            $this->render('back/activities/edit', ['activity' => $activityData, 'coaches' => $coaches]);
        } else {
            $this->render('front/activities/edit', ['activity' => $activityData, 'coaches' => $coaches]);
        }
    }
    
    // Admin & Coach: Update activity
    public function updateActivity($id) {
        $role = $this->getCurrentUserRole();
        if ($role !== 'admin' && $role !== 'coach') {
            $this->redirect('/login');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $activity = new SportActivity($this->db);
            $activity->id = $id;
            $activity->name = $this->sanitizeInput($_POST['name']);
            $activity->description = $this->sanitizeInput($_POST['description']);
            $activity->schedule = $this->sanitizeInput($_POST['schedule']);
            $activity->capacity = $this->sanitizeInput($_POST['capacity']);
            
            // For coaches, keep the existing coach_id
            if ($role === 'coach') {
                $activityData = $activity->getById($id);
                $activity->coach_id = $activityData['coach_id'];
            } else {
                $activity->coach_id = $this->sanitizeInput($_POST['coach_id']);
            }
            
            // Validation
            $errors = [];
            if (empty($activity->name)) {
                $errors[] = "Activity name is required";
            }
            if (empty($activity->description)) {
                $errors[] = "Description is required";
            }
            if (empty($activity->schedule)) {
                $errors[] = "Schedule is required";
            } else {
                // Validate that the schedule date is not in the past
                $scheduleDate = strtotime($activity->schedule);
                $currentDate = strtotime(date('Y-m-d'));
                if ($scheduleDate < $currentDate) {
                    $errors[] = "Schedule date cannot be in the past";
                }
            }
            if (empty($activity->capacity)) {
                $errors[] = "Capacity is required";
            } elseif (!is_numeric($activity->capacity) || $activity->capacity <= 0) {
                $errors[] = "Capacity must be a positive number";
            }
            if (empty($activity->coach_id)) {
                $errors[] = "Coach is required";
            }
            
            if (empty($errors)) {
                if ($activity->update()) {
                    $success = "Activity updated successfully";
                } else {
                    $error = "Failed to update activity";
                }
            }
            
            // Get updated activity data
            $activityData = $activity->getByIdWithCoach($id);
            
            // Get coaches for the dropdown
            $user = new User($this->db);
            $stmt = $user->getUsersByRole('coach');
            $coaches = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if ($role === 'admin') {
                if (isset($success)) {
                    $this->render('back/activities/edit', ['activity' => $activityData, 'coaches' => $coaches, 'success' => $success]);
                } elseif (isset($error)) {
                    $this->render('back/activities/edit', ['activity' => $activityData, 'coaches' => $coaches, 'error' => $error]);
                } else {
                    $this->render('back/activities/edit', ['activity' => $activityData, 'coaches' => $coaches, 'errors' => $errors]);
                }
            } else {
                if (isset($success)) {
                    $this->render('front/activities/edit', ['activity' => $activityData, 'coaches' => $coaches, 'success' => $success]);
                } elseif (isset($error)) {
                    $this->render('front/activities/edit', ['activity' => $activityData, 'coaches' => $coaches, 'error' => $error]);
                } else {
                    $this->render('front/activities/edit', ['activity' => $activityData, 'coaches' => $coaches, 'errors' => $errors]);
                }
            }
        } else {
            $this->editActivityForm($id);
        }
    }
    
    // Admin & Coach: Delete activity
    public function deleteActivity($id) {
        $role = $this->getCurrentUserRole();
        if ($role !== 'admin' && $role !== 'coach') {
            $this->redirect('/login');
            return;
        }
        
        // Check if coach is authorized to delete this activity
        if ($role === 'coach') {
            $activity = new SportActivity($this->db);
            $activityData = $activity->getById($id);
            if ($activityData['coach_id'] != $this->getCurrentUserId()) {
                $error = "You are not authorized to delete this activity";
                $stmt = $activity->getAllWithCoach();
                $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $this->render('front/activities/list', ['activities' => $activities, 'error' => $error]);
                return;
            }
        }
        
        $activity = new SportActivity($this->db);
        if ($activity->delete($id)) {
            $success = "Activity deleted successfully";
        } else {
            $error = "Failed to delete activity";
        }
        
        // Refresh the activity list
        $stmt = $activity->getAllWithCoach();
        $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if ($role === 'admin') {
            if (isset($success)) {
                $this->render('back/activities/list', ['activities' => $activities, 'success' => $success]);
            } else {
                $this->render('back/activities/list', ['activities' => $activities, 'error' => $error]);
            }
        } else {
            if (isset($success)) {
                $this->render('front/activities/list', ['activities' => $activities, 'success' => $success]);
            } else {
                $this->render('front/activities/list', ['activities' => $activities, 'error' => $error]);
            }
        }
    }
    
    // Member: View available activities
    public function viewActivities() {
        if (!$this->isLoggedIn() || $this->getCurrentUserRole() !== 'member') {
            $this->redirect('/login');
            return;
        }
        
        $activity = new SportActivity($this->db);
        $stmt = $activity->getAllWithCoach();
        $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get registration counts for each activity
        $registration = new Registration($this->db);
        foreach ($activities as &$act) {
            $act['registered_count'] = $registration->getCountByActivity($act['id']);
        }
        
        $this->render('front/activities/view', ['activities' => $activities]);
    }
    
    // Member: View activity details
    public function viewActivityDetail($activity_id) {
        if (!$this->isLoggedIn() || $this->getCurrentUserRole() !== 'member') {
            $this->redirect('/login');
            return;
        }
        
        $activity = new SportActivity($this->db);
        $activityData = $activity->getByIdWithCoach($activity_id);
        
        if (!$activityData) {
            $this->redirect('/member/activities');
            return;
        }
        
        $registration = new Registration($this->db);
        $regCount = $registration->getCountByActivity($activity_id);
        
        // Check if user is already registered
        $user_id = $this->getCurrentUserId();
        $isRegistered = $registration->isRegistered($activity_id, $user_id);
        
        $this->render('front/activities/detail', [
            'activity' => $activityData,
            'registered_count' => $regCount,
            'is_registered' => $isRegistered ? true : false
        ]);
    }
}
?>