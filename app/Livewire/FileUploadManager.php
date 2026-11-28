<?php

namespace App\Livewire;

use App\Models\UploadImport;
use App\Services\SpreadsheetImportService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class FileUploadManager extends Component
{
    use WithFileUploads;

    public $csvFile = null;

    public ?int $previewImportId = null;

    /** @var array<int, array<string, mixed>> */
    public array $previewValidRows = [];

    /** @var array<int, array{row: int, message: string}> */
    public array $previewErrors = [];

    public function previewUpload(SpreadsheetImportService $importer): void
    {
        $this->validate([
            'csvFile' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $content = file_get_contents($this->csvFile->getRealPath());
        $result = $importer->validateAndPreview(
            $content,
            Auth::user(),
            $this->csvFile->getClientOriginalName()
        );

        $this->previewImportId = $result['import']->id;
        $this->previewValidRows = $result['valid_rows'];
        $this->previewErrors = $result['errors'];
    }

    public function commitUpload(SpreadsheetImportService $importer): void
    {
        if (! $this->previewImportId) {
            return;
        }

        $import = UploadImport::findOrFail($this->previewImportId);
        $count = $importer->commit($import, $this->previewValidRows, Auth::user());

        $this->reset(['csvFile', 'previewImportId', 'previewValidRows', 'previewErrors']);
        session()->flash('status', "Committed {$count} Draft rows.");
    }

    public function render(): View
    {
        return view('livewire.file-upload-manager', [
            'imports' => UploadImport::with('uploader')->latest('id')->limit(50)->get(),
        ])->layout('components.layouts.app', ['title' => 'File Upload']);
    }
}
