<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\HttpService;
use Illuminate\Validation\Rule;

class LatestNews extends Component
{
    public $selectedApi;
    public $news;
    protected $httpService;

    // Whitelist delle fonti consentite
    protected array $allowedSources = [
        'https://newsapi.org/v2/top-headlines?country=it',
        'https://rss.cnn.com/rss/edition.rss',
        'https://internal.finance:8001/public-news.php' 
    ];

    public function __construct()
    {
        $this->httpService = app(HttpService::class);
    }

    public function fetchNews()
    {
        // Validazione contro la whitelist
        if (!in_array($this->selectedApi, $this->allowedSources)) {
            $this->news = 'Fonte non autorizzata';
            return;
        }

        // Richiesta HTTP protetta da HttpService
        $this->news = json_decode($this->httpService->getRequest($this->selectedApi), true);
    }

    public function render()
    {
        return view('livewire.latest-news');
    }
}
