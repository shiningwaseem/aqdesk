<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;

class ProjectFileController extends Controller
{
    public function store(
        Request $request,
        Project $project
    ) {
        $this->authorizeProjectAccess(
            $request,
            $project
        );

        $validated = $request->validate([
            'file' => [
                'required',

                File::types([
                    'pdf',
                    'doc',
                    'docx',
                    'xls',
                    'xlsx',
                    'ppt',
                    'pptx',
                    'txt',
                    'csv',
                    'jpg',
                    'jpeg',
                    'png',
                    'zip',
                ])->max('10mb'),
            ],
        ]);

        $uploadedFile = $validated['file'];

        $path = $uploadedFile->store(
            'projects/' . $project->id,
            'local'
        );

        ProjectFile::create([
            'project_id' => $project->id,

            'uploaded_by' =>
                $request->user()->id,

            'original_name' =>
                $uploadedFile->getClientOriginalName(),

            'file_path' => $path,

            'mime_type' =>
                $uploadedFile->getMimeType(),

            'file_size' =>
                $uploadedFile->getSize(),
        ]);

        return back()->with(
            'success',
            'Project file uploaded successfully.'
        );
    }

    public function download(
        Request $request,
        ProjectFile $projectFile
    ) {
        $project = $projectFile->project;

        $this->authorizeProjectAccess(
            $request,
            $project
        );

        abort_unless(
            Storage::disk('local')->exists(
                $projectFile->file_path
            ),
            404
        );

        return Storage::disk('local')->download(
            $projectFile->file_path,
            $projectFile->original_name
        );
    }

    public function destroy(
        Request $request,
        ProjectFile $projectFile
    ) {
        $project = $projectFile->project;

        /*
         * User must still have access to the project.
         * This prevents removed collaborators from
         * deleting files they previously uploaded.
         */
        $this->authorizeProjectAccess(
            $request,
            $project
        );

        /*
         * Only the project owner or the
         * user who uploaded the file may delete it.
         */
        abort_unless(
            $project->owner_id === $request->user()->id
            ||
            $projectFile->uploaded_by
                === $request->user()->id,
            403
        );

        if (
            Storage::disk('local')->exists(
                $projectFile->file_path
            )
        ) {
            Storage::disk('local')->delete(
                $projectFile->file_path
            );
        }

        $projectFile->delete();

        return back()->with(
            'success',
            'Project file deleted successfully.'
        );
    }

    private function authorizeProjectAccess(
        Request $request,
        Project $project
    ): void {
        if (
            $project->owner_id ===
            $request->user()->id
        ) {
            return;
        }

        $accepted = $project
            ->members()
            ->where(
                'user_id',
                $request->user()->id
            )
            ->where(
                'status',
                'accepted'
            )
            ->exists();

        abort_unless(
            $accepted,
            403
        );
    }
}