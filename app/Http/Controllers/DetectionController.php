<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DetectionController extends Controller
{
    /**
     * Show the TBC detection form.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('pages.detection.index');
    }

    /**
     * Process the TBC detection request using Naive Bayes.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function analyze(Request $request)
    {
        // 1. Validate incoming 9 symptoms
        $request->validate([
            'symptom_1' => 'required|in:1,0',
            'symptom_2' => 'required|in:1,0',
            'symptom_3' => 'required|in:1,0',
            'symptom_4' => 'required|in:1,0',
            'symptom_5' => 'required|in:1,0',
            'symptom_6' => 'required|in:1,0',
            'symptom_7' => 'required|in:1,0',
            'symptom_8' => 'required|in:1,0',
            'symptom_9' => 'required|in:1,0',
        ]);

        // 2. Here we would normally plug in the Naive Bayes calculation...
        // For now, let's just create a mocked response (randomly determining risk)
        $totalSymptoms = collect($request->only([
            'symptom_1', 'symptom_2', 'symptom_3', 'symptom_4', 'symptom_5', 
            'symptom_6', 'symptom_7', 'symptom_8', 'symptom_9'
        ]))->sum();

        // Simple mock logic: if more than 3 symptoms, high risk.
        $status = $totalSymptoms >= 4 ? 'Suspek TBC Tinggi' : 'Risiko Rendah';
        $probability = $totalSymptoms >= 4 ? rand(70, 95) : rand(10, 40);

        // 3. Return to the view with the result
        return back()->with('detection_result', [
            'status' => $status,
            'probability' => $probability,
            'total_symptoms' => $totalSymptoms
        ]);
    }
}
