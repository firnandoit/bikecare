<?php

namespace App\Services;

class StravaService
{
    protected $clientId;
    protected $clientSecret;
    protected $redirectUri;
    protected $baseUrl = 'https://www.strava.com/api/v3';
    protected $oauthUrl = 'https://www.strava.com/oauth';

    public function __construct()
    {
        // Variabel ini akan diambil dari file .env nantinya
        $this->clientId = getenv('STRAVA_CLIENT_ID');
        $this->clientSecret = getenv('STRAVA_CLIENT_SECRET');
        $this->redirectUri = base_url('api/strava/callback');
    }

    /**
     * Menghasilkan URL untuk diarahkan ke halaman login Strava
     */
    public function getConnectUrl()
    {
        $query = http_build_query([
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'response_type' => 'code',
            'scope' => 'activity:read_all',
            'approval_prompt' => 'force',
        ]);

        return $this->oauthUrl . '/authorize?' . $query;
    }

    /**
     * Menukar kode authorization dari callback dengan Access Token
     */
    public function exchangeToken($code)
    {
        $client = \Config\Services::curlrequest();
        $response = $client->post($this->oauthUrl . '/token', [
            'form_params' => [
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'code' => $code,
                'grant_type' => 'authorization_code'
            ]
        ]);

        if ($response->getStatusCode() === 200) {
            return json_decode($response->getBody(), true);
        }

        return false;
    }

    /**
     * Mengambil aktivitas terbaru dari Strava
     */
    public function getActivities($accessToken, $perPage = 30)
    {
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->get($this->baseUrl . '/athlete/activities', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken
                ],
                'query' => [
                    'per_page' => $perPage
                ]
            ]);

            if ($response->getStatusCode() === 200) {
                return json_decode($response->getBody(), true);
            }
        } catch (\Exception $e) {
            log_message('error', 'Strava fetch activities error: ' . $e->getMessage());
        }

        return false;
    }
}
