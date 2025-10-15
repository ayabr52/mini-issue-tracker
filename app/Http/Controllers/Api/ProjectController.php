<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\Issue;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // عرض كل المشاريع
    public function index()
    {
        return Project::all();
    }

    public function projectWithOpenPriorityIssue(Project $project)
{
    return Issue::where('project_id', $project->id)
                ->open() // Scope لحالة مفتوحة
                ->urgent() // Scope للأولوية العالية
                ->with('labels', 'assignee')
                ->withCount('comments')
                ->get();
}







    // إنشاء مشروع جديد
    public function store(Request $request)
{
    $projects = collect($request->all())->map(function ($data) {
        $validated = validator($data, [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:projects,code',
            'description' => 'nullable|string',
        ])->validate();

        return Project::create($validated);
    });

    return response()->json($projects, 201);
}


    // عرض مشروع واحد
    public function show(Project $project)
    {
        return $project;
    }

    // تعديل مشروع
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'code' => 'sometimes|required|string|max:50|unique:projects,code,' . $project->id,
            'description' => 'nullable|string',
        ]);

        $project->update($validated);

        return response()->json($project);
    }

    // حذف مشروع
   public function destroy($id)
{
    $project = Project::find($id);

    if (!$project) {
        return response()->json("Can't find project ...!", 404);
    }

    $project->delete();

    return response()->json(null, 204);
}



    public function test(){
        return response()->json("hi aya", 200, );
    }
}
