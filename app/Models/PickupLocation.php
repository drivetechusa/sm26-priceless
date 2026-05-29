<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PickupLocation extends Model
{
    /** @use HasFactory<\Database\Factories\PickupLocationFactory> */
    use HasFactory;

    protected $table = 'pickup_locations';
    public $timestamps = false;

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', 1);
    }

    public static function activeOptions()
    {
        $records = PickupLocation::active()->get();
        $options = [];
        foreach ($records as $record) {
            $options[$record->id] = $record->name;
        }

        return $options;
    }
}
