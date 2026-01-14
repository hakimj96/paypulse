<?php

use App\Models\User;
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

// Private organization channel - users can only listen to their organization
Broadcast::channel('organization.{organizationId}', function (User $user, int $organizationId) {
    return $user->organization_id === $organizationId;
});

// Private monitor channel - users can only listen to monitors in their organization
Broadcast::channel('monitor.{monitorId}', function (User $user, int $monitorId) {
    return $user->organization->monitors()->where('id', $monitorId)->exists();
});
