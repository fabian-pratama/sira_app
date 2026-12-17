<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ComplaintPhotoController extends Controller
{
    public function __invoke(Complaint $complaint): StreamedResponse
    {
        Gate::authorize('view', $complaint);

        $diskName = config('sira.complaints.disk', 'public');

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk($diskName);

        abort_unless($complaint->photo && $disk->exists($complaint->photo), 404);

        return $disk->response($complaint->photo, null, [
            'Cache-Control'          => 'private, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}