<?php

namespace App\Http\Controllers;

use App\Services\GitHubContributionsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GitHubActivityController extends Controller
{
    public function __construct(
        private readonly GitHubContributionsService $contributionsService
    ) {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $refresh = $request->boolean('refresh');
        $data = $this->contributionsService->getContributions($refresh);

        return response()
            ->json($data)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }
}
