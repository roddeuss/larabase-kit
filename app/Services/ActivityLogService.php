<?php

namespace App\Services;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Activity;

class ActivityLogService
{
    public function log(
        string $event,
        string $description,
        array $properties = [],
        ?Model $subject = null,
        Authenticatable|Model|null $causer = null
    ): Activity {
        $log = activity('larabasekit')
            ->event($event)
            ->withProperties($properties);

        if ($subject !== null) {
            $log->performedOn($subject);
        }

        if ($causer !== null) {
            $log->causedBy($causer);
        }

        return $log->log($description);
    }
}
