<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\DocumentValidation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = Document::with(['category', 'uploader']);

        // 1. Role-based visibility scoping
        if ($user->role === 'dosen') {
            // Dosen sees:
            // - Any document they uploaded (any status)
            // - Approved documents uploaded by others
            $query->where(function ($q) use ($user) {
                $q->where('uploaded_by', $user->id)
                  ->orWhere('status', Document::STATUS_APPROVED);
            });
        }

        // 2. Apply filters
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $documents = $query->latest()->paginate(10)->withQueryString();
        
        // Fetch categories and academic years for filter dropdowns
        $categories = DocumentCategory::orderBy('name')->get();
        
        // Dynamic academic years list from existing documents
        $academicYears = Document::select('academic_year')
            ->distinct()
            ->orderBy('academic_year', 'desc')
            ->pluck('academic_year')
            ->toArray();

        // Default list if empty
        if (empty($academicYears)) {
            $academicYears = ['2024/2025', '2023/2024', '2022/2023'];
        }

        return view('documents.index', compact('documents', 'categories', 'academicYears'));
    }

    public function create()
    {
        $user = Auth::user();
        if ($user->role === 'tim_akreditasi') {
            abort(403, 'Tim Akreditasi hanya bertugas memeriksa dokumen, tidak mengunggah.');
        }

        $categories = DocumentCategory::orderBy('name')->get();
        return view('documents.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->role === 'tim_akreditasi') {
            abort(403, 'Tim Akreditasi tidak memiliki izin mengunggah dokumen.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:document_categories,id'],
            'academic_year' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'file' => [
                'required',
                'file',
                'mimes:pdf,docx,xlsx,jpg,jpeg,png',
                'max:10240', // 10MB
            ],
        ], [
            'title.required' => 'Judul dokumen wajib diisi.',
            'category_id.required' => 'Kategori dokumen wajib dipilih.',
            'category_id.exists' => 'Kategori dokumen tidak valid.',
            'academic_year.required' => 'Tahun akademik wajib diisi.',
            'file.required' => 'File dokumen wajib diunggah.',
            'file.file' => 'Input harus berupa file.',
            'file.mimes' => 'Format file harus berupa PDF, DOCX, XLSX, atau Gambar (JPG, PNG).',
            'file.max' => 'Ukuran file tidak boleh melebihi 10 MB.',
        ]);

        // Store file
        $filePath = $request->file('file')->store('documents', 'local');

        // Create document
        Document::create([
            'title' => $validated['title'],
            'category_id' => $validated['category_id'],
            'academic_year' => $validated['academic_year'],
            'description' => $validated['description'],
            'file_path' => $filePath,
            'uploaded_by' => $user->id,
            'status' => Document::STATUS_PENDING,
        ]);

        return redirect()->route('documents.index')
            ->with('success', 'Dokumen berhasil diunggah dan sedang menunggu pemeriksaan.');
    }

    public function show(Document $document)
    {
        $user = Auth::user();

        // Check view permissions
        if ($user->role === 'dosen' && $document->uploaded_by !== $user->id && $document->status !== Document::STATUS_APPROVED) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat dokumen ini.');
        }

        $document->load(['category', 'uploader', 'validations.validator']);

        return view('documents.show', compact('document'));
    }

    public function validateDocument(Request $request, Document $document)
    {
        $user = Auth::user();

        if ($user->role === 'dosen') {
            abort(403, 'Dosen tidak memiliki izin untuk memvalidasi dokumen.');
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in([Document::STATUS_APPROVED, Document::STATUS_REVISION, Document::STATUS_REJECTED])],
            'notes' => ['required_if:status,' . Document::STATUS_REVISION . ',' . Document::STATUS_REJECTED, 'nullable', 'string'],
        ], [
            'status.required' => 'Keputusan validasi wajib dipilih.',
            'status.in' => 'Keputusan validasi tidak valid.',
            'notes.required_if' => 'Catatan pemeriksaan wajib diisi jika status Ditolak atau Perlu Revisi.',
        ]);

        // Begin Transaction equivalent / simple update
        $document->update([
            'status' => $validated['status'],
        ]);

        DocumentValidation::create([
            'document_id' => $document->id,
            'validated_by' => $user->id,
            'status' => $validated['status'],
            'notes' => $validated['notes'],
            'validated_at' => now(),
        ]);

        return redirect()->route('documents.show', $document->id)
            ->with('success', 'Status dokumen berhasil diperbarui menjadi: ' . ucfirst(str_replace('_', ' ', $validated['status'])));
    }

    public function download(Document $document)
    {
        $user = Auth::user();

        // Check download permissions
        if ($user->role === 'dosen' && $document->uploaded_by !== $user->id && $document->status !== Document::STATUS_APPROVED) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunduh dokumen ini.');
        }

        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'File tidak ditemukan di penyimpanan server.');
        }

        // Clean original filename for download
        $extension = pathinfo($document->file_path, PATHINFO_EXTENSION);
        $downloadName = str_replace([' ', '/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $document->title) . '.' . $extension;

        return Storage::disk('local')->download($document->file_path, $downloadName);
    }

    public function destroy(Document $document)
    {
        $user = Auth::user();

        // Permissions check
        if ($user->role === 'dosen') {
            if ($document->uploaded_by !== $user->id) {
                abort(403, 'Anda tidak memiliki hak akses untuk menghapus dokumen ini.');
            }
            if ($document->status === Document::STATUS_APPROVED) {
                return redirect()->route('documents.show', $document->id)
                    ->with('error', 'Dokumen yang telah disetujui tidak dapat dihapus oleh Dosen.');
            }
        }

        // Delete physical file
        if (Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }

        // Delete database record (cascades on validations)
        $document->delete();

        return redirect()->route('documents.index')
            ->with('success', 'Dokumen berhasil dihapus.');
    }
}
