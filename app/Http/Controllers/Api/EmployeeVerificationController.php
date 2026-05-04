<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\EmployeeVerificationRequest;
use App\Models\Employee;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class EmployeeVerificationController extends Controller
{
    public function verify(EmployeeVerificationRequest $request)
    {
        $matricule = trim($request->validated()['matricule']);

        $employee = Employee::where('matricule', $matricule)->first();

        if (!$employee)
        {
            return response()->json([
                'exists' => false,
                'allowed' => false,
                'message' => 'Matricule not found.',
            ], 404);
        }

        $verificationToken = Str::random(64);

        Cache::put(
            'employee_verification_' . $verificationToken,
            $employee->matricule,
            now()->addMinutes(30)
        );


        if (! $employee->is_active) {
            return response()->json([
                'exists' => true,
                'allowed' => false,
                'message' => 'This employee is inactive',
                'employee' => [
                    'fullname' => $employee->fullname,
                    'matricule' => $employee->matricule,
                ],
            ], 403);
        }

        return response()->json([
            'exists' => true,
            'allowed' => true,
            'message' => 'matricule verified successfully',
            'verification_token' => $verificationToken,
            'employee' => [
                'fullname' => $employee->fullname,
                'matricule' => $employee->matricule,
            ],
        ]);
    }
}
