<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Satu channel per pelanggan untuk thread chat dengan admin — boleh
// didengarkan oleh pelanggan pemilik thread itu sendiri, ATAU siapa pun
// dengan role admin (semua admin berbagi satu tampilan percakapan yang
// sama per pelanggan, bukan admin tertentu yang di-assign).
Broadcast::channel('chat.{customerId}', function (User $user, int $customerId) {
    return $user->canAccessCustomerChat($customerId);
});
