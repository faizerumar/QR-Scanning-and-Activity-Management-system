<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Child;
use App\Models\Division;
use App\Models\Guardian;
use App\Models\Lunch;
use App\Models\Refreshment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScanController extends Controller
{
    public function index()
    {
        return view('scanner.index');
    }

    /**
     * Dashboard totals and division-wise progress.
     */
    public function stats()
    {
        $divisions = Division::query()
            ->withCount('children')
            ->orderBy('division_number')
            ->get(['id', 'division_number', 'division_name']);

        $guardianStats = DB::table('child_guardians')
            ->join('children', 'children.id', '=', 'child_guardians.child_id')
            ->select('children.division_id')
            ->selectRaw('COUNT(*) as guardians_count')
            ->selectRaw('SUM(CASE WHEN attendance_is_present = 1 THEN 1 ELSE 0 END) as guardian_attendance_count')
            ->selectRaw('SUM(CASE WHEN refreshment_is_given = 1 THEN 1 ELSE 0 END) as guardian_refreshment_count')
            ->selectRaw('SUM(CASE WHEN lunch_is_given = 1 THEN 1 ELSE 0 END) as guardian_lunch_count')
            ->groupBy('children.division_id')
            ->get()
            ->keyBy('division_id');

        $childStats = DB::table('children')
            ->leftJoin('attendance', 'attendance.child_id', '=', 'children.id')
            ->leftJoin('refreshments', 'refreshments.child_id', '=', 'children.id')
            ->leftJoin('lunches', 'lunches.child_id', '=', 'children.id')
            ->select('children.division_id')
            ->selectRaw('SUM(CASE WHEN attendance.is_present = 1 THEN 1 ELSE 0 END) as attendance_count')
            ->selectRaw('SUM(CASE WHEN refreshments.is_given = 1 THEN 1 ELSE 0 END) as refreshment_count')
            ->selectRaw('SUM(CASE WHEN lunches.is_given = 1 THEN 1 ELSE 0 END) as lunch_count')
            ->groupBy('children.division_id')
            ->get()
            ->keyBy('division_id');

        $divisions->each(function ($division) use ($guardianStats, $childStats) {
            $guardian = $guardianStats->get($division->id);
            $child = $childStats->get($division->id);

            $division->guardians_count = (int) ($guardian->guardians_count ?? 0);

            $division->attendance_count = (int) ($child->attendance_count ?? 0);
            $division->refreshment_count = (int) ($child->refreshment_count ?? 0);
            $division->lunch_count = (int) ($child->lunch_count ?? 0);

            $division->guardian_attendance_count =
                (int) ($guardian->guardian_attendance_count ?? 0);

            $division->guardian_refreshment_count =
                (int) ($guardian->guardian_refreshment_count ?? 0);

            $division->guardian_lunch_count =
                (int) ($guardian->guardian_lunch_count ?? 0);
        });

        return response()->json([
            'total_children' => Child::count(),

            'attendance' => Attendance::where('is_present', true)->count(),

            'refreshments' => Refreshment::where('is_given', true)->count(),

            'lunches' => Lunch::where('is_given', true)->count(),

            'total_guardians' => Guardian::count(),

            'guardian_attendance' => Guardian::where(
                'attendance_is_present',
                true
            )->count(),

            'guardian_refreshments' => Guardian::where(
                'refreshment_is_given',
                true
            )->count(),

            'guardian_lunches' => Guardian::where(
                'lunch_is_given',
                true
            )->count(),

            'divisions' => $divisions,
        ]);
    }

    /**
     * Find a child using the existing QR code.
     */
    public function scan(Request $request)
    {
        $validated = $request->validate([
            'qr_code' => ['required', 'string', 'max:50'],
        ]);

        $child = Child::with([
            'division',
            'attendance',
            'refreshment',
            'lunch',
            'guardians',
        ])
            ->where('qr_code', trim($validated['qr_code']))
            ->first();

        if (!$child) {
            return response()->json([
                'success' => false,
                'message' => 'QR code not found. Please check the code.',
            ], 404);
        }

        return response()->json([
            'success' => true,

            'child' => [
                'id' => $child->id,
                'child_name' => $child->child_name,
                'child_number' => $child->child_number,
                'qr_code' => $child->qr_code,

                'division' => [
                    'division_name' => $child->division->division_name,
                    'division_number' => $child->division->division_number,
                ],

                'attendance' => (bool) ($child->attendance?->is_present ?? false),
                'refreshment' => (bool) ($child->refreshment?->is_given ?? false),
                'lunch' => (bool) ($child->lunch?->is_given ?? false),

                'guardians' => $child->guardians->map(function ($guardian) {
                    return [
                        'id' => $guardian->id,
                        'guardian_number' => $guardian->guardian_number,

                        'attendance_is_present' =>
                            (bool) $guardian->attendance_is_present,

                        'refreshment_is_given' =>
                            (bool) $guardian->refreshment_is_given,

                        'lunch_is_given' =>
                            (bool) $guardian->lunch_is_given,
                    ];
                })->values(),
            ],
        ]);
    }

    /**
     * Add the next guardian to a child.
     */
    public function addGuardian(Child $child)
    {
        $guardian = DB::transaction(function () use ($child) {
            // Lock the child row to prevent duplicate guardian numbers.
            Child::whereKey($child->id)->lockForUpdate()->first();

            $nextNumber = (int) $child->guardians()->max('guardian_number') + 1;

            return $child->guardians()->create([
                'guardian_number' => $nextNumber,
                'attendance_is_present' => false,
                'refreshment_is_given' => false,
                'lunch_is_given' => false,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Guardian ' . $guardian->guardian_number . ' added successfully.',

            'guardian' => [
                'id' => $guardian->id,
                'guardian_number' => $guardian->guardian_number,
                'attendance_is_present' => false,
                'refreshment_is_given' => false,
                'lunch_is_given' => false,
            ],
        ], 201);
    }

    
/**
 * Remove a guardian only when all activities are incomplete.
 */
public function removeGuardian(Child $child, Guardian $guardian)
{
    // Verify that this guardian belongs to the scanned child.
    if ((int) $guardian->child_id !== (int) $child->id) {
        return response()->json([
            'success' => false,
            'message' => 'This guardian does not belong to this child.',
        ], 404);
    }

    $result = DB::transaction(function () use ($child, $guardian) {

        // Lock the guardian record to prevent simultaneous updates.
        $lockedGuardian = Guardian::whereKey($guardian->id)
            ->lockForUpdate()
            ->first();

        if (!$lockedGuardian ||
            (int) $lockedGuardian->child_id !== (int) $child->id) {
            return [
                'success' => false,
                'status' => 404,
                'message' => 'Guardian record not found.',
            ];
        }

        // Prevent deletion if ANY activity is completed.
        if (
            $lockedGuardian->attendance_is_present ||
            $lockedGuardian->refreshment_is_given ||
            $lockedGuardian->lunch_is_given
        ) {
            return [
                'success' => false,
                'status' => 422,
                'message' => 'This guardian cannot be removed because at least one activity has been completed.',
            ];
        }

        $guardianNumber = $lockedGuardian->guardian_number;

        $lockedGuardian->delete();

        return [
            'success' => true,
            'status' => 200,
            'message' => 'Guardian ' . $guardianNumber . ' removed successfully.',
            'guardian_id' => $guardian->id,
        ];
    });

    $status = $result['status'];
    unset($result['status']);

    return response()->json($result, $status);
}


    /**
     * Update one activity belonging to one specific guardian.
     */
    public function updateGuardianActivity(
        Request $request,
        Child $child,
        Guardian $guardian,
        string $activity
    ) {
        $validated = $request->validate([
            'status' => ['required', 'boolean'],
        ]);

        if ((int) $guardian->child_id !== (int) $child->id) {
            return response()->json([
                'success' => false,
                'message' => 'This guardian does not belong to this child.',
            ], 404);
        }

        $fields = [
            'attendance' => [
                'status' => 'attendance_is_present',
                'timestamp' => 'attendance_marked_at',
                'label' => 'attendance',
            ],

            'refreshment' => [
                'status' => 'refreshment_is_given',
                'timestamp' => 'refreshment_given_at',
                'label' => 'refreshments',
            ],

            'lunch' => [
                'status' => 'lunch_is_given',
                'timestamp' => 'lunch_given_at',
                'label' => 'lunch',
            ],
        ];

        if (!isset($fields[$activity])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid guardian activity.',
            ], 422);
        }

        $status = (bool) $validated['status'];
        $field = $fields[$activity];

       DB::transaction(function () use ($guardian, $field, $status) {

    $lockedGuardian = Guardian::whereKey($guardian->id)
        ->lockForUpdate()
        ->firstOrFail();

    $lockedGuardian->update([
        $field['status'] => $status,
        $field['timestamp'] => $status ? now() : null,
    ]);

});

        return response()->json([
            'success' => true,
            'guardian_id' => $guardian->id,
            'activity' => $activity,
            'status' => $status,
            'message' => 'Guardian ' . $guardian->guardian_number
                . ' ' . $field['label'] . ' updated successfully.',
        ]);
    }

    /**
     * Update child attendance, refreshments, or lunch.
     */
    public function updateActivity(
        Request $request,
        Child $child,
        string $activity
    ) {
        $validated = $request->validate([
            'status' => ['required', 'boolean'],
        ]);

        $status = (bool) $validated['status'];

        $activities = [
            'attendance' => [
                'relation' => 'attendance',
                'status' => 'is_present',
                'timestamp' => 'marked_at',
                'label' => 'Child attendance',
            ],

            'refreshment' => [
                'relation' => 'refreshment',
                'status' => 'is_given',
                'timestamp' => 'distributed_at',
                'label' => 'Child refreshments',
            ],

            'lunch' => [
                'relation' => 'lunch',
                'status' => 'is_given',
                'timestamp' => 'distributed_at',
                'label' => 'Child lunch',
            ],
        ];

        if (!isset($activities[$activity])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid child activity.',
            ], 422);
        }

        $field = $activities[$activity];

        DB::transaction(function () use ($child, $field, $status) {
            $child->{$field['relation']}()->updateOrCreate([], [
                $field['status'] => $status,
                $field['timestamp'] => $status ? now() : null,
            ]);
        });

        return response()->json([
            'success' => true,
            'activity' => $activity,
            'status' => $status,
            'message' => $field['label'] . ' updated successfully.',
        ]);
    }
}
