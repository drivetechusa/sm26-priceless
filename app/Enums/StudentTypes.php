<?php

namespace App\Enums;

enum StudentTypes: string
{
    case COURSE_A = 'Beginner Basic';
    case COURSE_B = 'Beginner Plus';
    case COURSE_C = 'Beginner Premium';
    case teen = 'teen';
    case Teen = 'Teen';
    case TEEN = 'TEEN';
    case LXL = 'BTW Only';
    case INCAR = 'In-Car';
    case INCAR1 = 'in car';
    case POINT_REDUCTION = 'Point Reduction';
    case INSTRUCTOR_TRAINING = 'Instructor Course';
    case DRIVER_EVALUATION = 'Driver Evaluation';
    case ROAD_TESTING = 'Road Test Only';
    case PERMIT_TESTING = 'Permit Test';
    case LxL = 'LxL';
    case lxl = 'lxl';
    case LADS_HAND = 'LADS Hand';
    case DIP = 'DIP';
    case dip = 'dip';
    case CLASSROOM_ONLY = 'Classroom Only';
    case BEGINNER = 'Beginner';
    case BEGINNER_FAST_PASS = 'Beginner Fast Pass';

    public function label()
    {
        return match ($this) {
            self::COURSE_A => 'Course A',
            self::COURSE_B => 'Course B',
            self::COURSE_C => 'Course C',
            self::teen => 'teen',
            self::Teen => 'Teen',
            self::TEEN => 'TEEN',
            self::POINT_REDUCTION => 'Point Reduction',
            self::ROAD_TESTING => 'Road Test Only',
            self::PERMIT_TESTING => 'Permit Test Only',
            self::LXL => 'LxL',
            self::LxL => 'LxL',
            self::lxl => 'lxl',
            self::INSTRUCTOR_TRAINING => 'Instructor Training',
            self::DRIVER_EVALUATION => 'Driver Evaluation',
            self::LADS_HAND => 'LADS Hand',
            self::DIP => 'Point Reduction',
            self::dip => 'Point Reduction',
            self::INCAR => 'In-Car',
            self::INCAR1 => 'in car',
            self::CLASSROOM_ONLY => 'Classroom Only',
            self::BEGINNER => 'Beginner',
            self::BEGINNER_FAST_PASS => 'Beginner Fast Pass',

        };
    }

    public function extendedLabel()
    {
        return match ($this) {
            self::COURSE_A => '8 Hour Classroom | 6 Hours In-Car',
            self::COURSE_B => '8 Hour Classroom | 8 Hours In-Car',
            self::COURSE_C => '8 Hour Classroom | 10 Hours In-Car',
            self::POINT_REDUCTION => 'Point Reduction',
            self::DIP => 'Point Reduction',
            self::dip => 'Point Reduction',
            self::ROAD_TESTING => 'Road Test Only',
            self::PERMIT_TESTING => 'Permit Test Only',
            self::LXL => 'Lesson by Lesson',
            self::LxL => 'Lesson by Lesson',
        };
    }

    public function color()
    {
        return match ($this) {
            self::COURSE_A => 'yellow',
            self::COURSE_B => 'green',
            self::COURSE_C => 'orange',
            self::POINT_REDUCTION => 'red',
            self::DIP => 'red',
            self::dip => 'red',
            self::ROAD_TESTING => 'amber',
            self::PERMIT_TESTING => 'purple',
            self::LXL => 'blue',
            self::LxL => 'blue',
            self::INSTRUCTOR_TRAINING => 'blue',
            self::DRIVER_EVALUATION => 'blue',
            self::LADS_HAND => 'blue',
        };
    }

    public function carHours()
    {
        return match ($this) {
            self::COURSE_A => '6',
            self::COURSE_B => '8',
            self::COURSE_C => '10',
            self::POINT_REDUCTION => '0',
            self::ROAD_TESTING => '0',
            self::PERMIT_TESTING => '0',
        };
    }

    /**
     * Course types the public enrollment API is allowed to offer.
     *
     * The enum carries several case-variant duplicates from legacy data
     * (teen/Teen/TEEN, LXL/LxL/lxl, POINT_REDUCTION/DIP/dip). Only one
     * canonical case per course is exposed publicly so new website
     * enrollments always write a clean, consistent value.
     *
     * @return array<int, self>
     */
    public static function publicEnrollmentCases(): array
    {
        return [
            self::COURSE_A,
            self::COURSE_B,
            self::COURSE_C,
            self::Teen,
            self::LXL,
            self::POINT_REDUCTION,
        ];
    }
}
