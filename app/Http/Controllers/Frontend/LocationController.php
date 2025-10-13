<?php
// app/Http/Controllers/Frontend/LocationController.php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocationController extends Controller
{
    /**
     * Set or update user location
     */
    public function setLocation(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'country' => 'required|string|max:100',
        ]);

        $location = Location::updateOrCreate(
            ['user_id' => Auth::id()],
            $request->only(['latitude', 'longitude', 'address', 'city', 'country'])
        );

        return response()->json([
            'success' => true,
            'message' => 'Location updated successfully',
            'location' => $location
        ]);
    }

    /**
     * Get user's location
     */
    public function getUserLocation()
    {
        $location = Auth::user()->location;

        return response()->json([
            'location' => $location
        ]);
    }
}
