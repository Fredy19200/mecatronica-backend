<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Student;
use App\Models\Teacher;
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
            'category'    => 'nullable|string|max:100', // <-- AGREGADO
            'semester_id' => 'required|exists:semesters,id',
            'shift_id'    => 'required|exists:shifts,id',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240', 
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('projects', 'public');
        }

        $project = Project::create($data);

        // Sincronizar relaciones (Alumnos y Profesores)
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
        $data = $request->validate([
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'nullable|string|max:100',
            'semester_id' => 'sometimes|required|exists:semesters,id',
            'shift_id'    => 'sometimes|required|exists:shifts,id',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        if ($request->hasFile('image')) {
            // Eliminar imagen anterior si existe
            if ($project->image) {
                Storage::disk('public')->delete($project->image);
            }
            $data['image'] = $request->file('image')->store('projects', 'public');
        }

        $project->update($data);
        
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

    // FUNCIÓN PRIVADA PARA PROCESAR NOMBRES NUEVOS O IDS EXISTENTES
    private function syncRelations($project, $request)
    {
        // --- PROCESAR ESTUDIANTES ---
        if ($request->has('student_ids')) {
            $inputStudents = json_decode($request->student_ids, true);
            $studentIds = [];

            if (is_array($inputStudents)) {
                foreach ($inputStudents as $item) {
                    if (is_numeric($item)) {
                        $studentIds[] = $item;
                    } elseif (!empty($item)) {
                        $newStudent = Student::firstOrCreate(['name' => $item]);
                        $studentIds[] = $newStudent->id;
                    }
                }
                $project->students()->sync($studentIds);
            }
        }

        // --- PROCESAR PROFESORES ---
        if ($request->has('teacher_ids')) {
            $inputTeachers = json_decode($request->teacher_ids, true);
            $teacherIds = [];

            if (is_array($inputTeachers)) {
                foreach ($inputTeachers as $item) {
                    if (is_numeric($item)) {
                        $teacherIds[] = $item;
                    } elseif (!empty($item)) {
                        $newTeacher = Teacher::firstOrCreate(['name' => $item]);
                        $teacherIds[] = $newTeacher->id;
                    }
                }
                $project->teachers()->sync($teacherIds);
            }
        }
    }
}