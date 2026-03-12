<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        return response()->json(Document::all());
    }

    public function show(Document $document)
    {
        return response()->json($document);
    }

    /**
     * Handle PDF upload, store file, and create Document record.
     */
    public function upload(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'file' => 'required|file|mimes:pdf|max:10240', // max 10MB
        ]);

        $file = $request->file('file');

        // Store in storage/app/public/uploads
        $path = $file->store('uploads', 'public');

        $doc = Document::create([
            'title' => $data['title'],
            'filename' => $path,
            'uploaded_at' => now(),
        ]);

        return response()->json($doc, 201);
    }

    /**
     * Delete a document and its stored file by id.
     */
    public function destroy($id)
    {
        $document = Document::findOrFail($id);

        // Remove stored file if exists
        if ($document->filename && Storage::disk('public')->exists($document->filename)) {
            Storage::disk('public')->delete($document->filename);
        }

        $document->delete();

        return response()->json(null, 204);
    }
}
