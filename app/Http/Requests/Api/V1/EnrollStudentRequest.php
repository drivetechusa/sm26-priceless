<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\StudentTypes;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EnrollStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'firstname' => ['required', 'string', 'max:255'],
            'middlename' => ['nullable', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'suffix' => ['nullable', 'string', 'max:50'],
            'goes_by' => ['nullable', 'string', 'max:255'],
            'dob' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'in:male,female,other,prefer not to say'],

            'phone' => ['nullable', 'digits:10'],
            'secondary_phone' => ['nullable', 'digits:10'],
            'email' => ['nullable', 'email', 'max:255'],
            'student_phone' => ['nullable', 'digits:10'],
            'email_student' => ['nullable', 'email', 'max:255'],

            'street' => ['nullable', 'string', 'max:255'],
            'street1' => ['nullable', 'string', 'max:255'],
            'zip_id' => ['nullable', 'integer', 'exists:zipcodes,zipcode'],
            'neighborhood' => ['nullable', 'string', 'max:255'],

            'parent_name' => ['nullable', 'string', 'max:255'],
            'parent_relationship' => ['nullable', 'string', 'max:255'],
            'parent_name_alternate' => ['nullable', 'string', 'max:255'],
            'parent_alternate_relationship' => ['nullable', 'string', 'max:255'],
            'guardian_2_email' => ['nullable', 'email', 'max:255'],

            'high_school' => ['nullable', 'string', 'max:255'],

            'type' => ['required', 'string', 'in:'.implode(',', array_column(StudentTypes::publicEnrollmentCases(), 'value'))],

            'pickup_location_id' => ['nullable', 'integer', 'exists:pickup_locations,id'],
            'home_pickup' => ['nullable', 'boolean'],

            'seminar_id' => ['nullable', 'integer', 'exists:classes,id'],
        ];
    }
}
