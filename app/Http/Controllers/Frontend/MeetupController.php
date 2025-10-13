<?php
// app/Http/Controllers/Frontend/MeetupController.php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Meetup;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class MeetupController extends Controller
{
    protected $module_title;
    protected $module_name;
    protected $module_path;
    protected $module_icon;
    protected $module_model;

    public function __construct()
    {
        $this->module_title = 'Meetups';
        $this->module_name = 'meetups';
        $this->module_path = 'frontend';
        $this->module_icon = 'fa-solid fa-location-dot';
        $this->module_model = "App\Models\Meetup";
    }

    /**
     * Display a listing of public meetups
     */
    // In Frontend MeetupController index method
    public function index(Request $request)
    {
        $module_title = $this->module_title;
        $module_name = $this->module_name;
        $module_path = $this->module_path;
        $module_icon = $this->module_icon;
        $module_model = $this->module_model;
        $module_name_singular = Str::singular($module_name);

        $module_action = 'List';

        $meetups = $module_model::with(['organizer', 'location', 'confirmedParticipants'])
            ->where('status', 'upcoming')
            ->where('datetime', '>', now())
            ->orderBy('datetime')
            ->paginate(12);

        return view(
            "frontend.meetups.index",
            compact('module_title', 'module_name', 'module_path', 'module_icon', 'module_name_singular', 'module_action', 'meetups')
        );
    }

    /**
     * Display the specified meetup
     */
    public function show($id)
    {
        $module_title = $this->module_title;
        $module_name = $this->module_name;
        $module_path = $this->module_path;
        $module_icon = $this->module_icon;
        $module_model = $this->module_model;
        $module_name_singular = Str::singular($module_name);

        $module_action = 'Show';

        $meetup = $module_model::with(['organizer', 'location'])->findOrFail($id);

        return view(
            "frontend.meetups.show",
            compact('module_title', 'module_name', 'module_path', 'module_icon', 'module_name_singular', 'module_action', 'meetup')
        );
    }

    /**
     * Show the form for creating a new meetup
     */
    public function create()
    {
        $module_title = $this->module_title;
        $module_name = $this->module_name;
        $module_path = $this->module_path;
        $module_icon = $this->module_icon;
        $module_model = $this->module_model;
        $module_name_singular = Str::singular($module_name);

        $module_action = 'Create';

        // Get all locations for now (simplified)
        $locations = Location::all();

        return view(
            "frontend.meetups.create",
            compact('module_title', 'module_name', 'module_path', 'module_icon', 'module_name_singular', 'module_action', 'locations')
        );
    }

    /**
     * Store a newly created meetup
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'datetime' => 'required|date|after:now',
            'location_id' => 'required|exists:locations,id',
            'max_participants' => 'required|integer|min:2',
        ]);

        $meetup = Meetup::create([
            'organizer_id' => Auth::id(),
            'location_id' => $request->location_id,
            'name' => $request->name,
            'description' => $request->description,
            'datetime' => $request->datetime,
            'max_participants' => $request->max_participants,
            'status' => 'upcoming',
        ]);

        flash('Meetup created successfully!')->success();

        return redirect()->route('frontend.meetups.show', $meetup->id);
    }

    /**
     * Show user's meetups - SIMPLIFIED VERSION
     */
    public function myMeetups()
    {
        $module_title = 'My Meetups';
        $module_name = $this->module_name;
        $module_path = $this->module_path;
        $module_icon = $this->module_icon;
        $module_model = $this->module_model;

        // SIMPLIFIED: Just get meetups organized by the user
        $organized = Meetup::where('organizer_id', Auth::id())->latest()->get();

        // For now, just return empty for participating (we'll implement this later)
        $participating = collect([]);

        return view('frontend.meetups.my-meetups', compact(
            'module_title',
            'module_name',
            'module_path',
            'module_icon',
            'organized',
            'participating'
        ));
    }
}
