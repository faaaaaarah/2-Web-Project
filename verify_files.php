<?php
// Verify that all required files exist

$requiredFiles = [
    'config/database.php',
    'app/controllers/Controller.php',
    'app/controllers/UserController.php',
    'app/controllers/SportActivityController.php',
    'app/controllers/RegistrationController.php',
    'app/models/Model.php',
    'app/models/User.php',
    'app/models/SportActivity.php',
    'app/models/Registration.php',
    'index.php',
    'public/css/custom.css',
    'public/css/login.css',
    'public/js/validation.js',
    'app/views/partials/footer.php',
    'app/views/front/template.php',
    'app/views/back/template.php',
    'app/views/front/login.php',
    'app/views/back/dashboard.php',
    'app/views/back/users/list.php',
    'app/views/back/users/create.php',
    'app/views/back/users/edit.php',
    'app/views/back/activities/list.php',
    'app/views/back/activities/create.php',
    'app/views/back/activities/edit.php',
    'app/views/back/registrations/activity_registrations.php',
    'app/views/front/member_dashboard.php',
    'app/views/front/activities/view.php',
    'app/views/front/activities/detail.php',
    'app/views/front/registrations/my_registrations.php',
    'app/views/front/coach_dashboard.php',
    'app/views/front/activities/list.php',
    'app/views/front/activities/create.php',
    'app/views/front/activities/edit.php',
    'app/views/front/registrations/activity_registrations.php'
];

echo "<h1>File Verification</h1>\n\n";

$missingFiles = [];
$existingFiles = [];

foreach ($requiredFiles as $file) {
    if (file_exists($file)) {
        $existingFiles[] = $file;
    } else {
        $missingFiles[] = $file;
    }
}

if (empty($missingFiles)) {
    echo "<p style='color: green;'><strong>All required files are present!</strong></p>\n";
    echo "<p>Total files checked: " . count($requiredFiles) . "</p>\n";
} else {
    echo "<p style='color: red;'><strong>Some files are missing:</strong></p>\n";
    echo "<ul>\n";
    foreach ($missingFiles as $file) {
        echo "  <li>$file</li>\n";
    }
    echo "</ul>\n";
    
    echo "<p style='color: green;'><strong>Existing files:</strong></p>\n";
    echo "<ul>\n";
    foreach ($existingFiles as $file) {
        echo "  <li>$file</li>\n";
    }
    echo "</ul>\n";
}
?>