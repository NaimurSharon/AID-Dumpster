<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CKEditorController extends Controller
{
    public function upload(Request $request)
    {
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');

            $filename = 'ckeditor_' . $file->getClientOriginalName();

            // Define full path to the ckeditor folder inside public/storage
            $destination = public_path('storage/ckeditor');
            
            // Ensure the directory exists (optional but good practice)
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            
            // Move the file to public/storage/ckeditor
            $file->move($destination, $filename);


            return response()->json([
                'uploaded' => 1,
                'fileName' => $filename,
                'url' => asset('public/storage/ckeditor/' . $filename),
            ]);
        }

        return response()->json([
            'uploaded' => 0,
            'error' => ['message' => 'No file uploaded or invalid file type.']
        ], 400);
    }
}
