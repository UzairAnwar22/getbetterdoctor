<?php

namespace App\Http\Controllers;

use App\Exports\ImportExport\DownloadSampleFile;
use App\Imports\ImportExport\ImportFileData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class ExcelImportExportController extends Controller
{
    public function showImportExportForm()
    {
        $breadCrumbItems = [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Import / Export'],
        ];

        return view('import-export.form', compact('breadCrumbItems'));
    }

    public function downloadSampleFile()
    {
        return Excel::download(new DownloadSampleFile, 'example-file-'.time().'.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    public function importFile(Request $request)
    {

        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240', // Example max size is 10MB
        ]);

        $file = $request->file('file');

        // Store the file in the public folder
        $filePath = $file->store('uploads', 'public');

        return redirect()->route('import-export-view-file', $filePath);
    }

    public function loadFile($path)
    {
        $breadCrumbItems = [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Import / Export'],
        ];

        $filePath = storage_path("app/public/{$path}");

        if (!Storage::exists("public/{$path}")) {
            abort(404);
        }

        try {
            $data = Excel::toArray([], $filePath);

            $headers = $data[0][0] ?? [];
            // Filter out rows where all values are empty
            $rows = array_filter(array_slice($data[0], 1), function($row) {
                return !empty(array_filter($row));
            });

            return view('import-export.load-data', compact('headers', 'rows', 'breadCrumbItems'));

        } catch (\Exception $e) {
            Log::error('Error reading Excel file: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error reading Excel file. Please try again.');
        }
    }
}
