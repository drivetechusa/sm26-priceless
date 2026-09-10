<?php

namespace App\Models;

use App\Models\Scopes\ExcludesSandboxScope;
use Database\Factories\ClassroomFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    /** @use HasFactory<ClassroomFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::addGlobalScope(new ExcludesSandboxScope);
    }

    protected $fillable = [
        'school_id',
        'name',
        'street',
        'street1',
        'zip_id',
        'directions',
        'active',
        'teen_price',
        'ext_price',
        'adv_price',
        'lxl_price',
        'point_price',
        'latecancelfee',
        'dmvfee',
        'noshowfee',
        'registrationfee',
        'phone',
        'Capacity',
        'permit_test_price',
        'road_test_price',
        'evaluation_price',
        'instructor_course_price',
        'hand_controls_price',
        'insurance_price',
        'lxl_discount_price',
    ];

    public function casts()
    {
        return [
            'active' => 'boolean',
        ];
    }

    public function seminars()
    {
        return $this->hasMany(Seminar::class);
    }

    public function zipcode()
    {
        return $this->hasOne(Zipcode::class, 'zipcode', 'zip_id');
    }

    public function getAddressAttribute()
    {
        if ($this->zipcode instanceof Zipcode) {
            return "{$this->street}, {$this->zipcode->city}, {$this->zipcode->state} {$this->zipcode->zipcode}";
        }

        return $this->street;
    }

    public function scopeActive($query)
    {
        return $query->where('active', 1);
    }

    public static function activeClassroomOptions()
    {
        $classrooms = Classroom::active()->get();
        $options = [];
        foreach ($classrooms as $classroom) {
            $options[$classroom->id] = $classroom->name;
        }

        return $options;
    }
}
