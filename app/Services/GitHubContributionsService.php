<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GitHubContributionsService
{
    private const GRAPHQL_ENDPOINT = 'https://api.github.com/graphql';
    private const CACHE_TTL_SECONDS = 300; // 5 minutes
    private const STALE_TTL_SECONDS = 86400; // 24 hours fallback

    private const LEVEL_MAP = [
        'NONE' => 0,
        'FIRST_QUARTILE' => 1,
        'SECOND_QUARTILE' => 2,
        'THIRD_QUARTILE' => 3,
        'FOURTH_QUARTILE' => 4,
    ];

    public function getContributions(bool $forceRefresh = false): array
    {
        $username = (string) config('services.github.username');
        $token = (string) config('services.github.token');

        if ($username === '' || $token === '') {
            Log::warning('GitHub GraphQL configuration missing username or token.');

            return $this->unavailableResponse($username, 'GitHub contributions are not configured.');
        }

        $cacheKey = "github_contributions_v1:{$username}";
        $staleKey = "github_contributions_stale_v1:{$username}";

        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        $cached = Cache::get($cacheKey);
        if (is_array($cached) && ($cached['available'] ?? false) === true) {
            return $cached;
        }

        $fresh = $this->queryGraphQL($username, $token);
        if ($fresh !== null) {
            Cache::put($cacheKey, $fresh, self::CACHE_TTL_SECONDS);
            Cache::put($staleKey, $fresh, self::STALE_TTL_SECONDS);

            return $fresh;
        }

        $stale = Cache::get($staleKey);
        if (is_array($stale) && ($stale['available'] ?? false) === true) {
            $stale['stale'] = true;

            return $stale;
        }

        return $this->unavailableResponse($username, 'GitHub contributions are temporarily unavailable.');
    }

    private function queryGraphQL(string $username, string $token): ?array
    {
        $query = <<<'GRAPHQL'
query($username: String!, $from2024: DateTime!, $to2024: DateTime!, $from2025: DateTime!, $to2025: DateTime!, $from2026: DateTime!, $to2026: DateTime!) {
  user(login: $username) {
    lastYear: contributionsCollection {
      contributionCalendar {
        totalContributions
        weeks {
          contributionDays {
            date
            contributionCount
            contributionLevel
            color
          }
        }
      }
    }
    y2026: contributionsCollection(from: $from2026, to: $to2026) {
      contributionCalendar {
        totalContributions
        weeks {
          contributionDays {
            date
            contributionCount
            contributionLevel
            color
          }
        }
      }
    }
    y2025: contributionsCollection(from: $from2025, to: $to2025) {
      contributionCalendar {
        totalContributions
        weeks {
          contributionDays {
            date
            contributionCount
            contributionLevel
            color
          }
        }
      }
    }
    y2024: contributionsCollection(from: $from2024, to: $to2024) {
      contributionCalendar {
        totalContributions
        weeks {
          contributionDays {
            date
            contributionCount
            contributionLevel
            color
          }
        }
      }
    }
  }
}
GRAPHQL;

        try {
            $response = Http::timeout(8)
                ->withToken($token)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'User-Agent' => 'Laravel-Portfolio-GitHub-Sync',
                ])
                ->post(self::GRAPHQL_ENDPOINT, [
                    'query' => $query,
                    'variables' => [
                        'username' => $username,
                        'from2024' => '2024-01-01T00:00:00Z',
                        'to2024' => '2024-12-31T23:59:59Z',
                        'from2025' => '2025-01-01T00:00:00Z',
                        'to2025' => '2025-12-31T23:59:59Z',
                        'from2026' => '2026-01-01T00:00:00Z',
                        'to2026' => '2026-12-31T23:59:59Z',
                    ],
                ]);

            if ($response->status() === 403 || $response->status() === 429) {
                Log::warning('GitHub GraphQL rate limit reached.', [
                    'status' => $response->status(),
                    'remaining' => $response->header('X-RateLimit-Remaining'),
                    'reset' => $response->header('X-RateLimit-Reset'),
                ]);

                return null;
            }

            if (! $response->successful()) {
                Log::warning('GitHub GraphQL request failed.', [
                    'status' => $response->status(),
                ]);

                return null;
            }

            $payload = $response->json();

            if (! empty($payload['errors'])) {
                Log::warning('GitHub GraphQL returned API errors.', [
                    'messages' => array_map(
                        fn ($err) => $err['message'] ?? 'Unknown GraphQL error',
                        (array) $payload['errors']
                    ),
                ]);

                return null;
            }

            $user = $payload['data']['user'] ?? null;
            if (! is_array($user)) {
                Log::warning('GitHub GraphQL user node missing from response.');

                return null;
            }

            $totals = [
                'last_year' => (int) ($user['lastYear']['contributionCalendar']['totalContributions'] ?? 0),
                '2026' => (int) ($user['y2026']['contributionCalendar']['totalContributions'] ?? 0),
                '2025' => (int) ($user['y2025']['contributionCalendar']['totalContributions'] ?? 0),
                '2024' => (int) ($user['y2024']['contributionCalendar']['totalContributions'] ?? 0),
            ];

            $contributionsByDate = [];
            foreach (['y2024', 'y2025', 'y2026'] as $key) {
                $weeks = $user[$key]['contributionCalendar']['weeks'] ?? [];
                foreach ($weeks as $week) {
                    foreach ($week['contributionDays'] ?? [] as $day) {
                        $date = $day['date'] ?? null;
                        if (! $date) {
                            continue;
                        }
                        $contributionsByDate[$date] = [
                            'date' => $date,
                            'count' => (int) ($day['contributionCount'] ?? 0),
                            'level' => self::LEVEL_MAP[$day['contributionLevel'] ?? 'NONE'] ?? 0,
                            'color' => $day['color'] ?? '#ebedf0',
                        ];
                    }
                }
            }

            ksort($contributionsByDate);

            return [
                'available' => true,
                'stale' => false,
                'username' => $username,
                'profile_url' => 'https://github.com/' . $username,
                'totals' => $totals,
                'contributions' => array_values($contributionsByDate),
                'fetched_at' => now()->toIso8601String(),
            ];
        } catch (\Throwable $e) {
            Log::warning('GitHub GraphQL connection error.', [
                'exception' => $e->getMessage(),
            ]);

            return null;
        }
    }

    private function unavailableResponse(string $username, string $message): array
    {
        return [
            'available' => false,
            'stale' => false,
            'username' => $username ?: 'Vonnnnnnnnn05',
            'profile_url' => 'https://github.com/' . ($username ?: 'Vonnnnnnnnn05'),
            'totals' => [
                'last_year' => 0,
                '2026' => 0,
                '2025' => 0,
                '2024' => 0,
            ],
            'contributions' => [],
            'error' => $message,
            'fetched_at' => now()->toIso8601String(),
        ];
    }
}
