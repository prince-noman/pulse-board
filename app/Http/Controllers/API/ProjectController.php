<?php

namespace App\Http\Controllers\API;


use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Http\Requests\CheckProjectRequest;
use App\Http\Requests\StoreProjectRequest;
use App\Models\DeploymentCheck;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Create Project
    public function create(StoreProjectRequest $request){

        $validated = $request->validated();


        $project = Project::created($validated);


        return response()->json([
                'status' => 'success',
                'message' => 'Project Created',
                'project' => $project
        ], 201);
    }




    // project_check
    public function project_check(CheckProjectRequest $request){
        $validated = $request->validated();

        $deployment_check = DeploymentCheck::create($validated);


        return response()->json([
                'status' => 'success',
                'message' => 'Deployment Check Created',
                'project' => $deployment_check
        ], 201);
    }

    // mark_completed
    public function mark_completed(Request $request, DeploymentCheck $check){
  

        DeploymentCheck::update([
                'is_completed' => true,
                'completed_at' => Carbon::now()

        ]);

        return response()->json([
                'status' => 'success',
                'message' => 'Deployment check is completed',
        ], 200);
    }


}
