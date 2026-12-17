<?php

namespace App\Services;

use Carbon\CarbonInterface;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Read-only access to Google Search Console on behalf of a property
 * owner, from the refresh token they granted once: no Google SDK.
 */
class SearchConsole
{
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';

    private const API_URL = 'https://searchconsole.googleapis.com';

    /**
     * Google tokens live one hour: renewed a little before.
     */
    private const TOKEN_TTL_MINUTES = 55;

    /**
     * @param  array<int, string>  $dimensions  such as ['page'] or ['page', 'query']
     * @return array<int, array{keys: array<int, string>, clicks: float, impressions: float, ctr: float, position: float}>
     */
    public function searchAnalytics(CarbonInterface $from, CarbonInterface $to, array $dimensions): array
    {
        $siteUrl = rawurlencode(config('services.google_search_console.site_url'));

        return $this->client()
            ->post(self::API_URL . "/webmasters/v3/sites/{$siteUrl}/searchAnalytics/query", [
                'startDate' => $from->toDateString(),
                'endDate' => $to->toDateString(),
                'dimensions' => $dimensions,
                'rowLimit' => 25000,
            ])
            ->throw()
            ->json('rows', []);
    }

    /**
     * Whether Google indexed the URL, as the "URL inspection" tool says.
     *
     * @return array{verdict?: string, coverageState?: string, lastCrawlTime?: string}
     */
    public function inspect(string $url): array
    {
        return $this->client()
            ->post(self::API_URL . '/v1/urlInspection/index:inspect', [
                'inspectionUrl' => $url,
                'siteUrl' => config('services.google_search_console.site_url'),
                'languageCode' => 'fr-FR',
            ])
            ->throw()
            ->json('inspectionResult.indexStatusResult', []);
    }

    private function client(): PendingRequest
    {
        return Http::withToken($this->accessToken())->acceptJson();
    }

    private function accessToken(): string
    {
        return Cache::remember('google-search-console-token', now()->addMinutes(self::TOKEN_TTL_MINUTES), function (): string {
            $refreshToken = config('services.google_search_console.refresh_token');

            if (! $refreshToken) {
                throw new RuntimeException('GOOGLE_SEARCH_CONSOLE_REFRESH_TOKEN manquant dans le .env.');
            }

            return Http::asForm()
                ->post(self::TOKEN_URL, [
                    'grant_type' => 'refresh_token',
                    'client_id' => config('services.google_search_console.client_id'),
                    'client_secret' => config('services.google_search_console.client_secret'),
                    'refresh_token' => $refreshToken,
                ])
                ->throw()
                ->json('access_token');
        });
    }
}
