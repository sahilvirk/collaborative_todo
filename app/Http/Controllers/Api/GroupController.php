<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Exception;

class GroupController extends Controller
{
    /**
     * List all groups of logged-in user
     */
    public function index()
    {
        try {

            $groups = Group::where('owner_id', Auth::id())
                            ->latest()
                            ->get();

            return response()->json([
                'status' => true,
                'message' => 'Groups fetched successfully.',
                'data' => $groups
            ], 200);

        } catch (Exception $e) {

            Log::error('Group Index Error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.'
            ], 500);
        }
    }

    /**
     * Create Group
     */
    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'name' => 'required|string|max:255',
            ]);

            $group = Group::create([
                'name' => $validated['name'],
                'owner_id' => Auth::id(),
                'invite_code' => strtoupper(Str::random(8))
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Group created successfully.',
                'data' => $group
            ], 200);

        } catch (ValidationException $e) {

            return response()->json([
                'status' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 200);

        } catch (Exception $e) {

            Log::error('Group Store Error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.'
            ], 500);
        }
    }

    /**
     * Show single group
     */
    public function show($id)
    {
        try {

            $group = Group::find($id);

            if (!$group) {
                return response()->json([
                    'status' => false,
                    'message' => 'Group not found.'
                ], 200);
            }

            if ($group->owner_id != Auth::id()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized.'
                ], 200);
            }

            return response()->json([
                'status' => true,
                'data' => $group
            ], 200);

        } catch (Exception $e) {

            Log::error('Group Show Error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.'
            ], 500);
        }
    }

    /**
     * Update Group
     */
    public function update(Request $request, $id)
    {
        try {

            $group = Group::find($id);

            if (!$group) {
                return response()->json([
                    'status' => false,
                    'message' => 'Group not found.'
                ], 200);
            }

            if ($group->owner_id != Auth::id()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized.'
                ], 200);
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255'
            ]);

            $group->update([
                'name' => $validated['name']
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Group updated successfully.',
                'data' => $group
            ], 200);

        } catch (ValidationException $e) {

            return response()->json([
                'status' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 200);

        } catch (Exception $e) {

            Log::error('Group Update Error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.'
            ], 500);
        }
    }

    /**
     * Delete Group
     */
    public function destroy($id)
    {
        try {

            $group = Group::find($id);

            if (!$group) {
                return response()->json([
                    'status' => false,
                    'message' => 'Group not found.'
                ], 200);
            }

            if ($group->owner_id != Auth::id()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized.'
                ], 200);
            }

            $group->delete();

            return response()->json([
                'status' => true,
                'message' => 'Group deleted successfully.'
            ], 200);

        } catch (Exception $e) {

            Log::error('Group Delete Error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.'
            ], 500);
        }
    }
}