<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Fetch all categories with document status counts
        $categories = DocumentCategory::withCount([
            'documents',
            'documents as approved_count' => function ($query) {
                $query->where('status', Document::STATUS_APPROVED);
            },
            'documents as pending_count' => function ($query) {
                $query->where('status', Document::STATUS_PENDING);
            },
            'documents as revision_count' => function ($query) {
                $query->where('status', Document::STATUS_REVISION);
            },
            'documents as rejected_count' => function ($query) {
                $query->where('status', Document::STATUS_REJECTED);
            }
        ])->get();

        // Calculate completeness
        $totalCategories = $categories->count();
        $completedCategories = $categories->where('approved_count', '>', 0)->count();
        $completenessPercent = $totalCategories > 0 ? round(($completedCategories / $totalCategories) * 100) : 0;

        if ($user->role === 'dosen') {
            // Dosen sees their own upload stats
            $myDocsQuery = Document::where('uploaded_by', $user->id);
            $stats = [
                'total' => (clone $myDocsQuery)->count(),
                'approved' => (clone $myDocsQuery)->where('status', Document::STATUS_APPROVED)->count(),
                'pending' => (clone $myDocsQuery)->where('status', Document::STATUS_PENDING)->count(),
                'revision' => (clone $myDocsQuery)->where('status', Document::STATUS_REVISION)->count(),
                'rejected' => (clone $myDocsQuery)->where('status', Document::STATUS_REJECTED)->count(),
            ];
        } else {
            // Admin & Tim Akreditasi see global stats
            $stats = [
                'total' => Document::count(),
                'approved' => Document::where('status', Document::STATUS_APPROVED)->count(),
                'pending' => Document::where('status', Document::STATUS_PENDING)->count(),
                'revision' => Document::where('status', Document::STATUS_REVISION)->count(),
                'rejected' => Document::where('status', Document::STATUS_REJECTED)->count(),
            ];
        }

        // Recent documents
        $recentDocsQuery = Document::with(['category', 'uploader'])->latest();
        if ($user->role === 'dosen') {
            $recentDocsQuery->where('uploaded_by', $user->id);
        }
        $recentDocuments = $recentDocsQuery->limit(5)->get();

        return view('dashboard', compact(
            'categories',
            'stats',
            'completenessPercent',
            'completedCategories',
            'totalCategories',
            'recentDocuments'
        ));
    }

    public function monitoring()
    {
        $categories = DocumentCategory::withCount([
            'documents',
            'documents as approved_count' => function ($query) {
                $query->where('status', Document::STATUS_APPROVED);
            },
            'documents as pending_count' => function ($query) {
                $query->where('status', Document::STATUS_PENDING);
            },
            'documents as revision_count' => function ($query) {
                $query->where('status', Document::STATUS_REVISION);
            },
            'documents as rejected_count' => function ($query) {
                $query->where('status', Document::STATUS_REJECTED);
            }
        ])->get();

        $totalCategories = $categories->count();
        $completedCategories = $categories->where('approved_count', '>', 0)->count();
        $completenessPercent = $totalCategories > 0 ? round(($completedCategories / $totalCategories) * 100) : 0;

        return view('documents.monitoring', compact(
            'categories',
            'completenessPercent',
            'completedCategories',
            'totalCategories'
        ));
    }
}
