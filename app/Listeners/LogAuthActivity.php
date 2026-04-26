<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

class LogAuthActivity
{
    public function handle(Login|Logout $event): void
    {
        $description = match (true) {
            $event instanceof Login => 'login',
            $event instanceof Logout => 'logout',
        };

        $activity = activity('auth')->withProperties(['event' => class_basename($event),'guard' => property_exists($event, 'guard') ? $event->guard : null,
        ]);

        if (property_exists($event, 'user') && $event->user) {$activity->causedBy($event->user);
        }

        $activity->log($description);
    }
}
