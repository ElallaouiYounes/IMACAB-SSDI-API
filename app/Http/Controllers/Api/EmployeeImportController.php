<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\EmployeeImportRequest;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Spatie\SimpleExcel\SimpleExcelReader;

class EmployeeImportController extends Controller
{
    public function import(EmployeeImportRequest $request): JsonResponse
    {
        $uploadedFile = $request->file('file');

        $filename = uniqid('employees_', true) . '.csv';
        $storedPath = $uploadedFile->storeAs('imports', $filename, 'local');
        $fullPath = Storage::disk('local')->path($storedPath);

        $inserted = 0;
        $updated = 0;
        $unchanged = 0;
        $skipped = 0;

        try {
            foreach (SimpleExcelReader::create($fullPath)->getRows() as $row) {
                $matricule = trim((string) ($row['matricule'] ?? ''));
                $fullname = trim((string) ($row['fullname'] ?? ''));

                if ($matricule === '' || $fullname === '') {
                    $skipped++;
                    continue;
                }

                $isActiveRaw = $row['is_active'] ?? true;
                $isActive = filter_var($isActiveRaw, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

                if ($isActive === null) {
                    $isActive = in_array(
                        strtolower((string) $isActiveRaw),
                        ['1', 'true', 'yes', 'on'],
                        true
                    );
                }

                $employee = Employee::firstOrNew([
                    'matricule' => $matricule,
                ]);

                $isNew = ! $employee->exists;
                $changed = false;

                if ($employee->fullname !== $fullname) {
                    $employee->fullname = $fullname;
                    $changed = true;
                }

                if ((bool) $employee->is_active !== (bool) $isActive) {
                    $employee->is_active = $isActive;
                    $changed = true;
                }

                if ($isNew || $changed) {
                    $employee->save();

                    if ($isNew) {
                        $inserted++;
                    } else {
                        $updated++;
                    }
                } else {
                    $unchanged++;
                }
            }

            return response()->json([
                'message' => 'Employees imported successfully.',
                'inserted' => $inserted,
                'updated' => $updated,
                'unchanged' => $unchanged,
                'skipped' => $skipped,
            ]);
        } finally {
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }
    }
}
