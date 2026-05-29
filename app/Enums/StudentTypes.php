<?php

namespace App\Enums;

enum StudentTypes : string
{
    case COURSE_A = 'Course A';
    case COURSE_B = 'Course B';
    case COURSE_C = 'Course C';
    case teen = 'teen';
    case Teen = 'Teen';
    case TEEN = 'TEEN';
    case LXL = 'Lesson by Lesson';
    case INCAR = 'In-Car';
    case INCAR1 = 'in car';
    case POINT_REDUCTION = 'Point Reduction';
    case INSTRUCTOR_TRAINING = 'Instructor Training';
    case DRIVER_EVALUATION = 'Driver Evaluation';
    case ROAD_TESTING = 'Road Test Only';
    case PERMIT_TESTING = 'Permit Test Only';
    case LxL = 'LxL';
    case lxl = 'lxl';
    case LADS_HAND = 'LADS Hand';
    case DIP = 'DIP';
    case dip = 'dip';

    public function label()
    {
        return match ($this) {
            static::COURSE_A => 'Course A',
            static::COURSE_B => 'Course B',
            static::COURSE_C => 'Course C',
            static::teen => 'teen',
            static::Teen => 'Teen',
            static::TEEN => 'TEEN',
            static::POINT_REDUCTION => 'Point Reduction',
            static::ROAD_TESTING => 'Road Test Only',
            static::PERMIT_TESTING => 'Permit Test Only',
            static::LXL => 'LxL',
            static::LxL => 'LxL',
            static::lxl => 'lxl',
            static::INSTRUCTOR_TRAINING => 'Instructor Training',
            static::DRIVER_EVALUATION => 'Driver Evaluation',
            static::LADS_HAND => 'LADS Hand',
            static::DIP => 'Point Reduction',
            static::dip => 'Point Reduction',
            static::INCAR => 'In-Car',
            static::INCAR1 => 'in car',

        };
    }

    public function extendedLabel()
    {
        return match ($this) {
            static::COURSE_A => '8 Hour Classroom | 6 Hours In-Car',
            static::COURSE_B => '8 Hour Classroom | 8 Hours In-Car',
            static::COURSE_C => '8 Hour Classroom | 10 Hours In-Car',
            static::POINT_REDUCTION => 'Point Reduction',
            static::DIP => 'Point Reduction',
            static::dip => 'Point Reduction',
            static::ROAD_TESTING => 'Road Test Only',
            static::PERMIT_TESTING => 'Permit Test Only',
            static::LXL => 'Lesson by Lesson',
            static::LxL => 'Lesson by Lesson',
        };
    }

    public function color()
    {
        return match ($this) {
            static::COURSE_A => 'yellow',
            static::COURSE_B => 'green',
            static::COURSE_C => 'orange',
            static::POINT_REDUCTION => 'red',
            static::DIP => 'red',
            static::dip => 'red',
            static::ROAD_TESTING => 'amber',
            static::PERMIT_TESTING => 'purple',
            static::LXL => 'blue',
            static::LxL => 'blue',
            static::INSTRUCTOR_TRAINING => 'blue',
            static::DRIVER_EVALUATION => 'blue',
            static::LADS_HAND => 'blue',
        };
    }
    public function carHours()
    {
        return match ($this) {
            static::COURSE_A => '6',
            static::COURSE_B => '8',
            static::COURSE_C => '10',
            static::POINT_REDUCTION => '0',
            static::ROAD_TESTING => '0',
            static::PERMIT_TESTING => '0',
        };
    }
}
