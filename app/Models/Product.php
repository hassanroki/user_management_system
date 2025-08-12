<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Contracts\Activity;

class Product extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'price',
        'description',
        'quantity',
    ];

    /**
     * Configure the activity log options.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('product')
            ->logOnly(['name', 'price', 'description', 'quantity'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Add extra details to activity log (IP, Old Data, New Data).
     */
    public function tapActivity(Activity $activity, string $eventName): void
    {
        $activity->properties = $activity->properties->merge([
            'ip'       => request()->ip(),
            'old_data' => $this->getOriginal(),
            'new_data' => $this->getAttributes(),
        ]);
    }
}
