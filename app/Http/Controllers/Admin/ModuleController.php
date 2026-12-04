<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\ModuleFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ModuleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:edit course');
    }

    // Bulk create multiple modules under a lesson at once (AJAX, multipart)
    public function bulkStore(Request $request, Lesson $lesson)
    {
        $request->validate([
            'modules'                    => 'required|array|min:1',
            'modules.*.name'             => 'required|string|max:255',
            'modules.*.type'             => 'required|in:video,audio,file',
            'modules.*.video_link'       => 'nullable|url',
            'modules.*.duration'         => 'nullable|string|max:20',
            'modules.*.access_status'    => 'required|in:free,paid',
            'modules.*.files.*'          => 'nullable', // 50MB per file
        ]);

        $maxSerial = $lesson->modules()->max('serial');
        $created = [];

        foreach ($request->modules as $index => $moduleData) {
            $maxSerial++;

            $module = $lesson->modules()->create([
                'name'          => $moduleData['name'],
                'type'          => $moduleData['type'],
                'video_link'    => $moduleData['type'] === 'video' ? ($moduleData['video_link'] ?? null) : null,
                'duration'      => $moduleData['duration'] ?? null,
                'access_status' => $moduleData['access_status'],
                'serial'        => $maxSerial,
                'status'        => 1,
            ]);

            if ($request->hasFile("modules.$index.files")) {
                foreach ($request->file("modules.$index.files") as $file) {
                    $path = $file->store('module_files', 'public');
                    $module->files()->create([
                        'file_path'     => $path,
                        'original_name' => $file->getClientOriginalName(),
                    ]);
                }
            }

            $created[] = $module->load('files');
        }

        return response()->json([
            'success' => true,
            'message' => count($created) . ' module(s) added successfully!',
            'modules' => $created,
        ]);
    }

    // Update a single module
    public function update(Request $request, Module $module)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'type'          => 'required|in:video,audio,file',
            'video_link'    => 'nullable|url',
            'duration'      => 'nullable|string|max:20',
            'access_status' => 'required|in:free,paid',
            'files.*'       => 'nullable',
        ]);

        $module->update([
            'name'          => $request->name,
            'type'          => $request->type,
            'video_link'    => $request->type === 'video' ? $request->video_link : null,
            'duration'      => $request->duration,
            'access_status' => $request->access_status,
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('module_files', 'public');
                $module->files()->create([
                    'file_path'     => $path,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Module updated successfully!',
            'module'  => $module->load('files'),
        ]);
    }

    // Delete a module (+ its files)
    public function destroy(Module $module)
    {
        foreach ($module->files as $file) {
            if (Storage::disk('public')->exists($file->file_path)) {
                Storage::disk('public')->delete($file->file_path);
            }
        }

        $module->delete();

        return response()->json(['success' => true, 'message' => 'Module deleted successfully!']);
    }

    // Delete a single file from a module
    public function destroyFile(ModuleFile $file)
    {
        if (Storage::disk('public')->exists($file->file_path)) {
            Storage::disk('public')->delete($file->file_path);
        }

        $file->delete();

        return response()->json(['success' => true]);
    }

    // Reorder modules within a lesson (drag-drop)
    public function updateOrder(Request $request)
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'required|integer|exists:modules,id',
        ]);

        foreach ($request->order as $index => $id) {
            Module::where('id', $id)->update(['serial' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }

    // Toggle module status (free/paid switch isn't this - this is active/inactive)
    public function toggleStatus(Module $module)
    {
        $module->update(['status' => $module->status ? 0 : 1]);

        return response()->json(['success' => true, 'status' => $module->status]);
    }
}