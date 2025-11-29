<?php
require_once 'Controller.php';
require_once 'app/models/Registration.php';
require_once 'app/models/SportActivity.php';

class RegistrationController extends Controller {
    
    public function __construct($db) {
        parent::__construct($db);
    }
    
    // Member: Register for an activity
    public function register($activity_id) {
        if (!$this->isLoggedIn() || $this->getCurrentUserRole() !== 'member') {
            $this->redirect('/login');
            return;
        }
        
        $user_id = $this->getCurrentUserId();
        
        // Check if already registered
        $registration = new Registration($this->db);
        $existingRegistration = $registration->isRegistered($activity_id, $user_id);
        
        if ($existingRegistration) {
            $error = "You are already registered for this activity";
            
            // Get activity details
            $activity = new SportActivity($this->db);
            $activityData = $activity->getByIdWithCoach($activity_id);
            
            // Get registration count
            $regCount = $registration->getCountByActivity($activity_id);
            
            $this->render('front/activities/detail', [
                'activity' => $activityData,
                'registered_count' => $regCount,
                'error' => $error
            ]);
            return;
        }
        
        // Check if activity is full
        $activity = new SportActivity($this->db);
        $activityData = $activity->getById($activity_id);
        
        if (!$activityData) {
            $error = "Activity not found";
            $this->render('front/activities/view', ['error' => $error]);
            return;
        }
        
        $regCount = $registration->getCountByActivity($activity_id);
        if ($regCount >= $activityData['capacity']) {
            $error = "This activity is full";
            
            // Get updated activity details
            $activityData = $activity->getByIdWithCoach($activity_id);
            
            $this->render('front/activities/detail', [
                'activity' => $activityData,
                'registered_count' => $regCount,
                'error' => $error
            ]);
            return;
        }
        
        // Register for the activity
        $registration->activity_id = $activity_id;
        $registration->user_id = $user_id;
        $registration->registration_date = date('Y-m-d H:i:s');
        
        if ($registration->create()) {
            $success = "Successfully registered for the activity";
        } else {
            $error = "Failed to register for the activity";
        }
        
        // Get updated activity details
        $activityData = $activity->getByIdWithCoach($activity_id);
        $regCount = $registration->getCountByActivity($activity_id);
        
        if (isset($success)) {
            $this->render('front/activities/detail', [
                'activity' => $activityData,
                'registered_count' => $regCount,
                'success' => $success
            ]);
        } else {
            $this->render('front/activities/detail', [
                'activity' => $activityData,
                'registered_count' => $regCount,
                'error' => $error
            ]);
        }
    }
    
    // Member: View my registrations
    public function viewMyRegistrations() {
        if (!$this->isLoggedIn() || $this->getCurrentUserRole() !== 'member') {
            $this->redirect('/login');
            return;
        }
        
        $user_id = $this->getCurrentUserId();
        $registration = new Registration($this->db);
        $stmt = $registration->getByUser($user_id);
        $registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $this->render('front/registrations/my_registrations', ['registrations' => $registrations]);
    }
    
    // Coach: View registrations for their activities
    public function viewActivityRegistrations($activity_id) {
        if (!$this->isLoggedIn() || $this->getCurrentUserRole() !== 'coach') {
            $this->redirect('/login');
            return;
        }
        
        // Check if coach owns this activity
        $activity = new SportActivity($this->db);
        $activityData = $activity->getById($activity_id);
        
        if (!$activityData || $activityData['coach_id'] != $this->getCurrentUserId()) {
            $error = "You are not authorized to view registrations for this activity";
            
            // Get coach's activities
            $stmt = $activity->getByCoach($this->getCurrentUserId());
            $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $this->render('front/activities/my_activities', ['activities' => $activities, 'error' => $error]);
            return;
        }
        
        $registration = new Registration($this->db);
        $stmt = $registration->getByActivity($activity_id);
        $registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get activity details for display
        $activityData = $activity->getByIdWithCoach($activity_id);
        
        $this->render('front/registrations/activity_registrations', [
            'registrations' => $registrations,
            'activity' => $activityData
        ]);
    }
    
    // Member: Cancel registration
    public function cancelRegistration($activity_id) {
        if (!$this->isLoggedIn() || $this->getCurrentUserRole() !== 'member') {
            $this->redirect('/login');
            return;
        }
        
        $user_id = $this->getCurrentUserId();
        
        $registration = new Registration($this->db);
        if ($registration->deleteRegistration($activity_id, $user_id)) {
            $success = "Registration cancelled successfully";
        } else {
            $error = "Failed to cancel registration";
        }
        
        // Get updated activity details
        $activity = new SportActivity($this->db);
        $activityData = $activity->getByIdWithCoach($activity_id);
        $regCount = $registration->getCountByActivity($activity_id);
        
        if (isset($success)) {
            $this->render('front/activities/detail', [
                'activity' => $activityData,
                'registered_count' => $regCount,
                'success' => $success
            ]);
        } else {
            $this->render('front/activities/detail', [
                'activity' => $activityData,
                'registered_count' => $regCount,
                'error' => $error
            ]);
        }
    }
    
    // Admin: View all registrations for an activity
    public function viewAllRegistrations($activity_id) {
        if (!$this->checkRole('admin')) return;
        
        $registration = new Registration($this->db);
        $stmt = $registration->getByActivity($activity_id);
        $registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get activity details
        $activity = new SportActivity($this->db);
        $activityData = $activity->getByIdWithCoach($activity_id);
        
        $this->render('back/registrations/activity_registrations', [
            'registrations' => $registrations,
            'activity' => $activityData
        ]);
    }
}
?>