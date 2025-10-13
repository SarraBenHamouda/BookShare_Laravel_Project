<?php

namespace App\Http\Controllers\Backend;

use App\Models\Exchange;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExchangeController extends BackendBaseController
{
    public function __construct()
    {
        $this->module_title = 'Exchanges';
        $this->module_name = 'exchanges';
        $this->module_path = 'backend';
        $this->module_icon = 'fa-solid fa-exchange-alt';
        $this->module_model = "App\Models\Exchange";
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $module_title = $this->module_title;
        $module_name = $this->module_name;
        $module_path = $this->module_path;
        $module_icon = $this->module_icon;
        $module_model = $this->module_model;
        $module_name_singular = Str::singular($module_name);

        $module_action = 'List';

        $$module_name = $module_model::with(['offeredBook', 'requestedBook', 'proposer'])->paginate();

        logUserAccess($module_title . ' ' . $module_action);

        return view(
            "{$module_path}.{$module_name}.index",
            compact('module_title', 'module_name', 'module_path', 'module_icon', 'module_name_singular', 'module_action', "{$module_name}")
        );
    }

    /**
     * Display the specified resource.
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

        $$module_name_singular = $module_model::with(['offeredBook', 'requestedBook', 'proposer'])->findOrFail($id);

        logUserAccess($module_title . ' ' . $module_action . ' | Id: ' . $$module_name_singular->id);

        return view(
            "{$module_path}.{$module_name}.show",
            compact('module_title', 'module_name', 'module_path', 'module_icon', 'module_name_singular', 'module_action', "{$module_name_singular}")
        );
    }
}
