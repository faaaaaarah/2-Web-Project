<?php
// Display all routes in the application

$routes = [
    'Public Routes' => [
        '/' => 'Landing page (redirects to login)',
        '/login' => 'Login page',
        '/login/process' => 'Process login form',
        '/logout' => 'Logout user'
    ],
    
    'Admin Routes' => [
        '/admin/dashboard' => 'Admin dashboard',
        '/admin/users' => 'List all users',
        '/admin/users/create' => 'Show create user form',
        '/admin/users/create/process' => 'Process create user form',
        '/admin/users/edit?id={id}' => 'Show edit user form',
        '/admin/users/update?id={id}' => 'Process edit user form',
        '/admin/users/delete?id={id}' => 'Delete user',
        '/admin/activities' => 'List all activities',
        '/admin/activities/create' => 'Show create activity form',
        '/admin/activities/create/process' => 'Process create activity form',
        '/admin/activities/edit?id={id}' => 'Show edit activity form',
        '/admin/activities/update?id={id}' => 'Process edit activity form',
        '/admin/activities/delete?id={id}' => 'Delete activity',
        '/admin/registrations/view?activity_id={id}' => 'View registrations for an activity'
    ],
    
    'Coach Routes' => [
        '/coach/dashboard' => 'Coach dashboard',
        '/coach/activities' => 'List coach\'s activities',
        '/coach/activities/create' => 'Show create activity form',
        '/coach/activities/create/process' => 'Process create activity form',
        '/coach/activities/edit?id={id}' => 'Show edit activity form',
        '/coach/activities/update?id={id}' => 'Process edit activity form',
        '/coach/activities/delete?id={id}' => 'Delete activity',
        '/coach/registrations/view?activity_id={id}' => 'View registrations for coach\'s activity'
    ],
    
    'Member Routes' => [
        '/member/dashboard' => 'Member dashboard',
        '/member/activities' => 'Browse available activities',
        '/member/activities/register?activity_id={id}' => 'Register for an activity',
        '/member/activities/cancel?activity_id={id}' => 'Cancel registration for an activity',
        '/member/registrations' => 'View my registrations'
    ]
];

echo "<h1>Sports Management System - Routes</h1>\n\n";

foreach ($routes as $category => $routeList) {
    echo "<h2>$category</h2>\n";
    echo "<ul>\n";
    
    foreach ($routeList as $route => $description) {
        echo "  <li><strong>$route</strong> - $description</li>\n";
    }
    
    echo "</ul>\n\n";
}
?>