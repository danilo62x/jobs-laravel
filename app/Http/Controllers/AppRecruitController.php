<?php

namespace App\Http\Controllers;

use App\Support\JbData;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AppRecruitController extends Controller
{
    public function jobs(): View
    {
        return view('pages.app.jobs', ['pageTitle' => 'Minhas vagas']);
    }

    public function pipeline(int $id): View|RedirectResponse
    {
        $job = null;
        foreach (JbData::jobs() as $j) {
            if ($j['id'] === $id) {
                $job = $j;
                break;
            }
        }
        if (!$job) {
            return redirect()->route('app.jobs');
        }

        return view('pages.app.pipeline', [
            'pageTitle' => $job['title'],
            'job' => $job,
        ]);
    }

    public function candidates(): View
    {
        return view('pages.app.candidates', ['pageTitle' => 'Candidatos']);
    }

    public function companies(): View
    {
        return view('pages.app.companies', ['pageTitle' => 'Empresas']);
    }
}
