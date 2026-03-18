<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        return Project::with(['semester', 'shift', 'students', 'teachers'])->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'semester_id' => 'required|exists:semesters,id',
            'shift_id'    => 'required|exists:shifts,id',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240', 
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('projects', 'public');
            $data['image'] = $path;
        }

        $project = Project::create($data);

        // Procesar IDs si vienen como JSON string (común en FormData)
        $this->syncRelations($project, $request);

        return response()->json($project->load(['semester', 'shift']), 201);
    }

    public function show(Project $project)
    {
        return $project->load(['semester', 'shift', 'students', 'teachers']);
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'semester_id' => 'sometimes|required|exists:semesters,id',
            'shift_id'    => 'sometimes|required|exists:shifts,id',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        if ($request->hasFile('image')) {
            // 1. Borrar imagen vieja si existe
            if ($project->image) {
                Storage::disk('public')->delete($project->image);
            }
            // 2. Guardar la nueva
            $path = $request->file('image')->store('projects', 'public');
            $data['image'] = $path;
        }

        $project->update($data);
        $this->syncRelations($project, $request);

        return response()->json($project->load(['semester', 'shift']));
    }

    public function destroy(Project $project)
    {
        if ($project->image) {
            Storage::disk('public')->delete($project->image);
        }
        $project->delete();
        return response()->json(null, 204);
    }

    // Helper para evitar repetir código de sincronización
    private function syncRelations($project, $request)
    {
        if ($request->has('student_ids')) {
            // Si viene de FormData, a veces llega como string, lo convertimos a array
            $students = is_string($request->student_ids) ? json_decode($request->student_ids) : $request->student_ids;
            $project->students()->sync($students);
        }
        if ($request->has('teacher_ids')) {
            $teachers = is_string($request->teacher_ids) ? json_decode($request->teacher_ids) : $request->teacher_ids;
            $project->teachers()->sync($teachers);
        }
    }
}