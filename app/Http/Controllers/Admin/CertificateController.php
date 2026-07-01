<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::with('studentProfile.user')
            ->latest()
            ->get();

        return view(
            'admin.certificates.index',
            compact('certificates')
        );
    }

    public function verify()
    {

    }
}