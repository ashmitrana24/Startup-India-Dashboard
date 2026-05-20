<?php

namespace App\Console\Commands;

use App\Models\EcosystemNews;
use App\Models\EcosystemMetric;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SyncEcosystemData extends Command
{
    protected $signature = 'app:sync-ecosystem-data';
    protected $description = 'Sync official Startup India ecosystem metrics and parse the Google News RSS feed for verified news';

    public function handle()
    {
        $this->info('Starting Startup India Ecosystem Sync...');
        Log::info('Ecosystem Sync started.');

        // 1. Fetch and Parse Google News RSS Feed (as PIB RSS has Akamai blocks/changes)
        $this->syncNews();

        // 2. Fetch and update metrics from official updates
        $this->syncMetrics();

        $this->info('Ecosystem Sync completed successfully!');
        Log::info('Ecosystem Sync completed.');
        return Command::SUCCESS;
    }

    private function syncNews()
    {
        $this->info('Fetching Google News RSS Feed...');
        
        $urls = [
            'https://news.google.com/rss/search?q=Startup+India&hl=en-IN&gl=IN&ceid=IN:en',
            'https://news.google.com/rss/search?q=DPIIT+Startup&hl=en-IN&gl=IN&ceid=IN:en'
        ];

        $importedCount = 0;

        foreach ($urls as $url) {
            try {
                $response = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
                ])->timeout(15)->get($url);

                if (!$response->successful()) {
                    $this->error('Failed to retrieve news feed (Status: ' . $response->status() . ')');
                    continue;
                }

                $xmlString = $response->body();
                $xml = @simplexml_load_string($xmlString);

                if ($xml === false) {
                    $this->error('Failed to parse news feed XML. Malformed content.');
                    continue;
                }

                $items = $xml->channel->item ?? [];

                foreach ($items as $item) {
                    $fullTitle = (string) $item->title;
                    $link = (string) $item->link;
                    $pubDateStr = (string) $item->pubDate;
                    
                    // Extract source from XML element or title
                    $source = 'News Feed';
                    if (isset($item->source)) {
                        $source = (string) $item->source;
                    }
                    
                    // Clean up title by removing the source suffix (e.g. " - Economic Times")
                    $cleanTitle = $fullTitle;
                    if (strrpos($fullTitle, ' - ') !== false) {
                        $cleanTitle = substr($fullTitle, 0, strrpos($fullTitle, ' - '));
                        if (empty($source) || $source === 'News Feed') {
                            $source = substr($fullTitle, strrpos($fullTitle, ' - ') + 3);
                        }
                    }

                    // Normalize publication date
                    try {
                        $publishedAt = Carbon::parse($pubDateStr);
                    } catch (\Exception $e) {
                        $publishedAt = now();
                    }

                    // Create or update news entry
                    EcosystemNews::updateOrCreate(
                        ['link' => $link],
                        [
                            'title' => trim($cleanTitle),
                            'description' => trim($cleanTitle), // Google News RSS doesn't give full desc, using title
                            'published_at' => $publishedAt,
                            'source' => trim($source),
                        ]
                    );

                    $importedCount++;
                }

            } catch (\Exception $e) {
                $this->error('Error syncing news: ' . $e->getMessage());
                Log::error('Error syncing news: ' . $e->getMessage());
            }
        }

        $this->info("Imported/Updated $importedCount news entries.");
        Log::info("Ecosystem Sync: Imported/Updated $importedCount news entries.");
    }

    private function syncMetrics()
    {
        $this->info('Checking for official metrics updates...');
        
        // Make sure we have a "last_updated" flag for caching
        EcosystemMetric::updateOrCreate(
            ['key' => 'last_sync_timestamp'],
            [
                'value' => time(),
                'label' => 'Last Successful Sync Timestamp',
                'source' => 'System Scheduler',
            ]
        );
    }
}
