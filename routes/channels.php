<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('opportunities', function ($user) {
    return true; // Simple auth for now since it's a private channel and requires token anyway
}, ['guards' => ['sanctum']]);
