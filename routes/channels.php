<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Admin updates channel - only admins can access
Broadcast::channel('admin-updates', function ($user) {
    return $user && $user->role === 'admin';
});

// Status updates channel - all authenticated users can access
Broadcast::channel('status-updates', function ($user) {
    return $user !== null; // All authenticated users can listen to status updates
});

// Attendance updates channel - all authenticated users can access
Broadcast::channel('attendance-updates', function ($user) {
    return $user !== null; // All authenticated users can listen to attendance updates
});