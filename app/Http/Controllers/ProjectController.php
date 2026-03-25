<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    // 1. LISTAR PROYECTOS
    public function index()
    {
        return response()->json(Project::with(['semester', 'shift', 'students', 'teachers'])->get());
    }

    // 2. GUARDAR PROYECTO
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
            $data['image'] = $request->file('image')->store('projects', 'public');
        }

        $project = Project::create($data);

        // Sincronizar relaciones
        $this->syncRelations($project, $request);

        return response()->json($project->load(['semester', 'shift', 'students', 'teachers']), 201);
    }

    // 3. MOSTRAR UN PROYECTO
    public function show(Project $project)
    {
        return response()->json($project->load(['semester', 'shift', 'students', 'teachers']));
    }

    // 4. ACTUALIZAR PROYECTO
    public function update(Request $request, Project $project)
    {
        // Validamos. Usamos 'sometimes' para que solo valide lo que viene.
        $data = $request->validate([
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'semester_id' => 'sometimes|required|exists:semesters,id',
            'shift_id'    => 'sometimes|required|exists:shifts,id',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        if ($request->hasFile('image')) {
            // Borrar imagen vieja si existe
            if ($project->image) {
                Storage::disk('public')->delete($project->image);
            }
            $data['image'] = $request->file('image')->store('projects', 'public');
        }

        // Actualizamos los campos de texto e imagen
        $project->update($data);
        
        // Sincronizamos las relaciones Many-to-Many
        $this->syncRelations($project, $request);

        return response()->json([
            'message' => 'Proyecto actualizado',
            'project' => $project->load(['semester', 'shift', 'students', 'teachers'])
        ]);
    }

    // 5. ELIMINAR PROYECTO
    public function destroy(Project $project)
    {
        if ($project->image) {
            Storage::disk('public')->delete($project->image);
        }
        
        $project->delete();
        
        return response()->json(['message' => 'Proyecto eliminado'], 200);
    }

    // HELPER: Sincronización de relaciones Many-to-Many
    private function syncRelations($project, $request)
    {
        // Para Estudiantes
        if ($request->has('student_ids')) {
            $students = is_string($request->student_ids) 
                ? json_decode($request->student_ids, true) 
                : $request->student_ids;
            
            // Si después del decode o si ya era array, sincronizamos
            if (is_array($students)) {
                $project->students()->sync($students);
            }
        }

        // Para Profesores
        if ($request->has('teacher_ids')) {
            $teachers = is_string($request->teacher_ids) 
                ? json_decode($request->teacher_ids, true) 
                : $request->teacher_ids;

            if (is_array($teachers)) {
                $project->teachers()->sync($teachers);
            }
        }
    }
}