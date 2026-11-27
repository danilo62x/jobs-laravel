<?php

namespace App\Http\Controllers;

use App\Support\JbData;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JobController extends Controller
{
    public function index(): View
    {
        return view('pages.jobs', ['pageTitle' => 'Vagas']);
    }

    public function show(string $slug): View|RedirectResponse
    {
        $job = JbData::jobBySlug($slug);
        if (!$job) {
            return redirect()->route('jobs');
        }

        return view('pages.job-detail', [
            'pageTitle' => $job['title'],
            'job' => $job,
            'company' => JbData::companyById($job['companyId']),
        ]);
    }
}
