<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::where(
            'student_profile_id',
            auth()->user()->studentProfile->id
        )
            ->latest()
            ->get();

        return view(
            'student.skills.index',
            compact('portfolios')
        );
    }

    public function store(Request $request)
    {
        dd('MASUK PORTFOLIO CONTROLLER');
        
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'github' => 'nullable|url',
            'demo' => 'nullable|url',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $thumbnail = null;

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request
                ->file('thumbnail')
                ->store('portfolios', 'public');
        }

        Portfolio::create([
            'student_profile_id' => auth()->user()->studentProfile->id,
            'title' => $request->title,
            'description' => $request->description,
            'github' => $request->github,
            'demo' => $request->demo,
            'thumbnail' => $thumbnail,
            'status' => 'pending',
            'xp' => 0,
        ]);

        return redirect()
            ->route('student.skills', ['tab' => 'portfolio'])
            ->with('success', 'Portofolio berhasil diajukan.');
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        //
    }

    public function destroy(Portfolio $portfolio)
    {
        //
    }
}