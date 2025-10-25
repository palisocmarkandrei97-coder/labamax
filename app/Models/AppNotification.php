<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\DatabaseNotification;

class AppNotification extends DatabaseNotification
{
    // Extending Laravel's DatabaseNotification makes interacting with notifications easier.
}
