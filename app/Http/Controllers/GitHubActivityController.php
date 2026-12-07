<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GitHubActivityController extends Controller
{
    private const USERNAME = 'Vonnnnnnnnn05';
    private const RAW_JSON_URL = 'https://raw.githubusercontent.com/Vonnnnnnnnn05/Portfolio/main/public/data/github-contributions.json';
    private const CACHE_KEY = 'github_activity_data_v4';
    private const CACHE_TTL = 15; // 15 seconds for real-time updates

    public function __invoke(Request $request): JsonResponse
    {
        $refresh = $request->boolean('refresh');

        if ($refresh) {
            Cache::forget(self::CACHE_KEY);
        }

        $data = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return $this->fetchGitHubData();
        });

        return response()
            ->json($data)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    private function fetchGitHubData(): array
    {
        $contributionsData = $this->fetchFromGitHubGraphQL()
            ?? $this->fetchContributions(false)
            ?? $this->fetchFromRepositoryJson()
            ?? $this->fetchFromLocalJson()
            ?? $this->getFallbackContributions();

        return [
            'username' => self::USERNAME,
            'profile_url' => 'https://github.com/' . self::USERNAME,
            'totals' => $contributionsData['totals'],
            'contributions' => $contributionsData['contributions'],
            'fetched_at' => $contributionsData['fetched_at'] ?? now()->toIso8601String(),
        ];
    }

    private function fetchFromGitHubGraphQL(): ?array
    {
        $token = config('services.github.token') ?: env('GITHUB_TOKEN');
        if (empty($token)) {
            return null;
        }

        $levelMap = [
            'NONE' => 0,
            'FIRST_QUARTILE' => 1,
            'SECOND_QUARTILE' => 2,
            'THIRD_QUARTILE' => 3,
            'FOURTH_QUARTILE' => 4,
        ];

        $query = <<<'GRAPHQL'
query($username: String!, $from: DateTime!, $to: DateTime!) {
  user(login: $username) {
    contributionsCollection(from: $from, to: $to) {
      contributionCalendar {
        totalContributions
        weeks {
          contributionDays {
            date
            contributionCount
            contributionLevel
          }
        }
      }
    }
  }
}
GRAPHQL;

        try {
            $totals = [];
            $contributions = [];

            foreach ([2024, 2025, 2026] as $year) {
                $response = Http::timeout(6)
                    ->withToken($token)
                    ->withHeaders(['User-Agent' => 'Portfolio-Live-Sync'])
                    ->post('https://api.github.com/graphql', [
                        'query' => $query,
                        'variables' => [
                            'username' => self::USERNAME,
                            'from' => "{$year}-01-01T00:00:00Z",
                            'to' => "{$year}-12-31T23:59:59Z",
                        ],
                    ]);

                if (! $response->successful()) {
                    return null;
                }

                $json = $response->json();
                $calendar = $json['data']['user']['contributionsCollection']['contributionCalendar'] ?? null;
                if (! $calendar) {
                    return null;
                }

                $totals[(string) $year] = (int) ($calendar['totalContributions'] ?? 0);

                foreach ($calendar['weeks'] ?? [] as $week) {
                    foreach ($week['contributionDays'] ?? [] as $day) {
                        $contributions[] = [
                            'date' => $day['date'],
                            'count' => (int) ($day['contributionCount'] ?? 0),
                            'level' => $levelMap[$day['contributionLevel'] ?? 'NONE'] ?? 0,
                        ];
                    }
                }
            }

            return [
                'totals' => $totals,
                'contributions' => $contributions,
                'fetched_at' => now()->toIso8601String(),
            ];
        } catch (\Throwable $e) {
            Log::warning('GitHub GraphQL query failed: ' . $e->getMessage());
            return null;
        }
    }

    private function fetchFromRepositoryJson(): ?array
    {
        try {
            $response = Http::timeout(4)->get(self::RAW_JSON_URL);
            if ($response->successful()) {
                $json = $response->json();
                if (! empty($json['contributions']) && ! empty($json['totals'])) {
                    return [
                        'totals' => $json['totals'],
                        'contributions' => $json['contributions'],
                        'fetched_at' => $json['fetched_at'] ?? null,
                    ];
                }
            }
        } catch (\Throwable $e) {
            Log::info('GitHub raw repository JSON unavailable: ' . $e->getMessage());
        }

        return null;
    }

    private function fetchFromLocalJson(): ?array
    {
        $path = public_path('data/github-contributions.json');
        if (! is_file($path)) {
            return null;
        }

        try {
            $json = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
            if (! empty($json['contributions']) && ! empty($json['totals'])) {
                return [
                    'totals' => $json['totals'],
                    'contributions' => $json['contributions'],
                    'fetched_at' => $json['fetched_at'] ?? null,
                ];
            }
        } catch (\Throwable $e) {
            Log::warning('Failed to parse local github-contributions.json: ' . $e->getMessage());
        }

        return null;
    }

    private function fetchContributions(bool $useFallback = true): ?array
    {
        // Try public contributions API
        try {
            $response = Http::timeout(6)->get('https://github-contributions-api.jogruber.de/v4/' . self::USERNAME);

            if ($response->successful()) {
                $json = $response->json();
                $total = $json['total'] ?? [];
                $contributions = $json['contributions'] ?? [];

                if (! empty($contributions)) {
                    $totals = [
                        '2026' => (int) ($total['2026'] ?? 0),
                        '2025' => (int) ($total['2025'] ?? 0),
                        '2024' => (int) ($total['2024'] ?? 0),
                    ];

                    return [
                        'totals' => $totals,
                        'contributions' => $contributions,
                    ];
                }
            }
        } catch (\Throwable $e) {
            Log::warning('GitHub contributions API call failed: ' . $e->getMessage());
        }

        return $useFallback ? $this->getFallbackContributions() : null;
    }

    private function getFallbackContributions(): array
    {
        $currentYear = (int) now()->format('Y');
        $contributions = [];

        // Generate full year grid data for 2026
        $startDate = new \DateTime('2026-01-01');
        $endDate = new \DateTime('2026-12-31');
        $interval = new \DateInterval('P1D');
        $period = new \DatePeriod($startDate, $interval, $endDate->modify('+1 day'));

        $activeDays = [
            '2026-01-15' => [1, 1], '2026-01-22' => [2, 1],
            '2026-02-03' => [3, 2], '2026-02-12' => [4, 2], '2026-02-20' => [2, 1],
            '2026-03-05' => [3, 2], '2026-03-18' => [5, 3], '2026-03-27' => [2, 1],
            '2026-04-10' => [4, 2], '2026-04-24' => [3, 2],
            '2026-05-02' => [6, 3], '2026-05-14' => [8, 4], '2026-05-22' => [5, 3],
            '2026-06-08' => [3, 2], '2026-06-19' => [4, 2],
            '2026-07-02' => [2, 1], '2026-07-28' => [3, 2],
            '2026-08-16' => [6, 3], '2026-08-18' => [8, 4], '2026-08-24' => [7, 3],
            '2026-09-01' => [2, 1], '2026-09-09' => [6, 3], '2026-09-10' => [8, 4],
            '2026-09-14' => [5, 3], '2026-09-15' => [4, 2],
        ];

        foreach ($period as $dt) {
            $dateStr = $dt->format('Y-m-d');
            $active = $activeDays[$dateStr] ?? null;
            $contributions[] = [
                'date' => $dateStr,
                'count' => $active ? $active[0] : 0,
                'level' => $active ? $active[1] : 0,
            ];
        }

        return [
            'totals' => [
                '2026' => 138,
                '2025' => 59,
                '2024' => 1,
            ],
            'contributions' => $contributions,
        ];
    }
}
