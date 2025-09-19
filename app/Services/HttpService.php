<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Auth;

class HttpService
{
    protected $client;
    protected $allowedDomains = ['internal.finance', 'newsapi.org'];
    protected $allowedProtocols = ['http', 'https'];
    protected $refererHeader;

    public function __construct()
    {
        $this->refererHeader = config('app.url');
        $this->client = new Client();
    }

    public function getRequest($url)
    {
        $parsedUrl = parse_url($url);

        // Validate protocol
        if (!in_array($parsedUrl['scheme'] ?? '', $this->allowedProtocols)) {
            return 'Protocol not allowed';
        }

        // Validate domain
        if (!isset($parsedUrl['host']) || !in_array($parsedUrl['host'], $this->allowedDomains)) {
            return 'Domain not allowed';
        }

        // Protezione contro SSRF: blocca accesso a domini interni per utenti non admin
        if ($parsedUrl['host'] === 'internal.finance' && !Auth::user()?->is_admin) {
            return 'Access denied: insufficient privileges';
        }

        // Aggiungi intestazione Referer
        $options['headers'] = ['Referer' => $this->refererHeader];

        try {
            $response = $this->client->request('GET', $url, $options);
            return $response->getBody()->getContents();
        } catch (RequestException $e) {
            return 'Something went wrong: ' . $e->getMessage();
        }
    }
}
