<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Child;
use App\Models\Division;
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

    // Dashboard totals and division-wise progress for all six activities.
    public function stats()
    {
        $divisions = Division::query()
            ->withCount([
                'children',
                'children as attendance_count' => function ($query) {
                    $query->whereHas('attendance', function ($activity) {
                        $activity->where('is_present', true);
                    });
                },
                'children as guardian_attendance_count' => function ($query) {
                    $query->whereHas('attendance', function ($activity) {
                        $activity->where('guardian_is_present', true);
                    });
                },
                'children as refreshment_count' => function ($query) {
                    $query->whereHas('refreshment', function ($activity) {
                        $activity->where('is_given', true);
                    });
                },
                'children as lunch_count' => function ($query) {
                    $query->whereHas('lunch', function ($activity) {
                        $activity->where('is_given', true);
                    });
                },
                'children as guardian_refreshment_count' => function ($query) {
                    $query->whereHas('refreshment', function ($activity) {
                        $activity->where('guardian_is_given', true);
                    });
                },
                'children as guardian_lunch_count' => function ($query) {
                    $query->whereHas('lunch', function ($activity) {
                        $activity->where('guardian_is_given', true);
                    });
                },
            ])
            ->orderBy('division_number')
            ->get(['id', 'division_number', 'division_name']);

        return response()->json([
            'total_children' => Child::count(),
            'attendance' => Attendance::where('is_present', true)->count(),
            'guardian_attendance' => Attendance::where('guardian_is_present', true)->count(),
            'refreshments' => Refreshment::where('is_given', true)->count(),
            'lunches' => Lunch::where('is_given', true)->count(),
            'guardian_refreshments' => Refreshment::where('guardian_is_given', true)->count(),
            'guardian_lunches' => Lunch::where('guardian_is_given', true)->count(),
            'divisions' => $divisions,
        ]);
    }

    // Find a child using the existing printed QR value.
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
                'guardian_attendance' => (bool) ($child->attendance?->guardian_is_present ?? false),
                'refreshment' => (bool) ($child->refreshment?->is_given ?? false),
                'lunch' => (bool) ($child->lunch?->is_given ?? false),
                'guardian_refreshment' => (bool) ($child->refreshment?->guardian_is_given ?? false),
                'guardian_lunch' => (bool) ($child->lunch?->guardian_is_given ?? false),
            ],
        ]);
    }

    // Update one activity without changing any of the other five.
    public function updateActivity(Request $request, Child $child, string $activity)
    {
        $validated = $request->validate([
            'status' => ['required', 'boolean'],
        ]);

        $status = (bool) $validated['status'];

        $allowedActivities = [
            'attendance',
            'guardian_attendance',
            'refreshment',
            'lunch',
            'guardian_refreshment',
            'guardian_lunch',
        ];

        if (!in_array($activity, $allowedActivities, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid activity.',
            ], 422);
        }

        DB::transaction(function () use ($child, $activity, $status) {
            if ($activity === 'attendance') {
                $child->attendance()->updateOrCreate([], [
                    'is_present' => $status,
                    'marked_at' => $status ? now() : null,
                ]);
            } elseif ($activity === 'guardian_attendance') {
                $child->attendance()->updateOrCreate([], [
                    'guardian_is_present' => $status,
                    'guardian_marked_at' => $status ? now() : null,
                ]);
            } elseif ($activity === 'refreshment') {
                $child->refreshment()->updateOrCreate([], [
                    'is_given' => $status,
                    'distributed_at' => $status ? now() : null,
                ]);
            } elseif ($activity === 'lunch') {
                $child->lunch()->updateOrCreate([], [
                    'is_given' => $status,
                    'distributed_at' => $status ? now() : null,
                ]);
            } elseif ($activity === 'guardian_refreshment') {
                $child->refreshment()->updateOrCreate([], [
                    'guardian_is_given' => $status,
                    'guardian_distributed_at' => $status ? now() : null,
                ]);
            } elseif ($activity === 'guardian_lunch') {
                $child->lunch()->updateOrCreate([], [
                    'guardian_is_given' => $status,
                    'guardian_distributed_at' => $status ? now() : null,
                ]);
            }
        });

        $labels = [
            'attendance' => 'Child attendance',
            'guardian_attendance' => 'Guardian attendance',
            'refreshment' => 'Child refreshments',
            'lunch' => 'Child lunch',
            'guardian_refreshment' => 'Guardian refreshments',
            'guardian_lunch' => 'Guardian lunch',
        ];

        return response()->json([
            'success' => true,
            'activity' => $activity,
            'status' => $status,
            'message' => ($labels[$activity] ?? 'Activity') . ' updated successfully.',
        ]);
    }
}
