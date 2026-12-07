import fs from 'node:fs/promises';
import path from 'node:path';

const USERNAME = process.env.GITHUB_USERNAME || 'Vonnnnnnnnn05';
const TOKEN = process.env.GH_CONTRIB_TOKEN;
const OUTPUT_PATH = path.resolve(process.cwd(), 'public/data/github-contributions.json');
const YEARS = [2024, 2025, 2026];

if (!TOKEN) {
  console.error('Error: GH_CONTRIB_TOKEN environment variable is required.');
  process.exit(1);
}

const LEVEL_MAP = {
  NONE: 0,
  FIRST_QUARTILE: 1,
  SECOND_QUARTILE: 2,
  THIRD_QUARTILE: 3,
  FOURTH_QUARTILE: 4,
};

const QUERY = `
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
`;

async function fetchYearContributions(year) {
  const from = `${year}-01-01T00:00:00Z`;
  const to = `${year}-12-31T23:59:59Z`;

  const response = await fetch('https://api.github.com/graphql', {
    method: 'POST',
    headers: {
      Authorization: `Bearer ${TOKEN}`,
      'Content-Type': 'application/json',
      'User-Agent': 'Portfolio-GitHub-Contributions-Action',
    },
    body: JSON.stringify({
      query: QUERY,
      variables: { username: USERNAME, from, to },
    }),
  });

  if (!response.ok) {
    const body = await response.text();
    throw new Error(`GitHub GraphQL HTTP ${response.status} for ${year}: ${body}`);
  }

  const payload = await response.json();

  if (Array.isArray(payload.errors) && payload.errors.length > 0) {
    throw new Error(`GitHub GraphQL error for ${year}: ${JSON.stringify(payload.errors)}`);
  }

  const calendar = payload?.data?.user?.contributionsCollection?.contributionCalendar;
  if (!calendar) {
    throw new Error(`Missing contributionCalendar in response for ${year}.`);
  }

  const days = [];
  for (const week of calendar.weeks || []) {
    for (const day of week.contributionDays || []) {
      days.push({
        date: day.date,
        count: Number(day.contributionCount) || 0,
        level: LEVEL_MAP[day.contributionLevel] ?? 0,
      });
    }
  }

  return {
    total: Number(calendar.totalContributions) || 0,
    days,
  };
}

async function readExistingData(filePath) {
  try {
    const raw = await fs.readFile(filePath, 'utf8');
    return JSON.parse(raw);
  } catch {
    return null;
  }
}

async function main() {
  const totals = {};
  const contributions = [];

  for (const year of YEARS) {
    const { total, days } = await fetchYearContributions(year);
    totals[String(year)] = total;
    contributions.push(...days);
  }

  contributions.sort((a, b) => a.date.localeCompare(b.date));

  const nextCore = {
    username: USERNAME,
    profile_url: `https://github.com/${USERNAME}`,
    totals,
    contributions,
  };

  const existing = await readExistingData(OUTPUT_PATH);
  const existingCore = existing
    ? {
        username: existing.username,
        profile_url: existing.profile_url,
        totals: existing.totals,
        contributions: existing.contributions,
      }
    : null;

  if (existingCore && JSON.stringify(existingCore) === JSON.stringify(nextCore)) {
    console.log('No contribution changes detected. Skipping file write.');
    return;
  }

  const output = {
    ...nextCore,
    fetched_at: new Date().toISOString(),
  };

  await fs.mkdir(path.dirname(OUTPUT_PATH), { recursive: true });
  await fs.writeFile(OUTPUT_PATH, JSON.stringify(output, null, 2) + '\n', 'utf8');
  console.log(`Updated ${OUTPUT_PATH} (${contributions.length} days across ${YEARS.join(', ')}).`);
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
