<?php

namespace App\Http\Controllers\Student;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::where(
            'student_profile_id',
            auth()->user()->studentProfile->id
        )
            ->latest()
            ->get();

        return view(
            'student.skills.index',
            compact('certificates')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'issuer' => 'required|max:255',
            'issue_date' => 'required|date',
            'description' => 'nullable',
            'certificate_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $path = $request
            ->file('certificate_file')
            ->store('certificates', 'public');

        Certificate::create([
            'student_profile_id' => auth()->user()->studentProfile->id,
            'title' => $request->title,
            'issuer' => $request->issuer,
            'issue_date' => $request->issue_date,
            'description' => $request->description,
            'certificate_file' => $path,
            'status' => 'pending',
            'xp' => 0,
        ]);

        return redirect()
            ->route('student.skills', ['tab' => 'certificate'])
            ->with('success', 'Sertifikat berhasil diajukan.');
    }

    public function update(Request $request, Certificate $certificate)
    {
        //
    }

    public function destroy(Certificate $certificate)
    {
        // Pastikan hanya pemilik sertifikat yang bisa menghapus
        if ($certificate->student_profile_id != auth()->user()->studentProfile->id) {
            abort(403);
        }

        // Hapus file jika ada
        if (
            $certificate->certificate_file &&
            Storage::disk('public')->exists($certificate->certificate_file)
        ) {
            Storage::disk('public')->delete($certificate->certificate_file);
        }

        // Hapus data
        $certificate->delete();

        return redirect()
            ->route('student.skills', ['tab' => 'certificate'])
            ->with('success', 'Sertifikat berhasil dihapus.');
    }
}