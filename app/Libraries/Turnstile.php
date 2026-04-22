<?php

namespace App\Libraries;

/**
 * Cloudflare Turnstile verification library.
 *
 * Verifies a Turnstile challenge response token server-side.
 * Keys are loaded from the environment:
 *   TURNSTILE_SITE_KEY
 *   TURNSTILE_SECRET_KEY
 */
class Turnstile
{
    private const VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    private string $siteKey;
    private string $secretKey;

    public function __construct()
    {
        $this->siteKey   = env('TURNSTILE_SITE_KEY', '');
        $this->secretKey = env('TURNSTILE_SECRET_KEY', '');
    }

    /**
     * Returns the Turnstile site key for use in HTML widgets.
     */
    public function getSiteKey(): string
    {
        return $this->siteKey;
    }

    /**
     * Returns true when both keys are configured.
     */
    public function isConfigured(): bool
    {
        // Disable Turnstile on localhost for development
        $ip = service('request')->getIPAddress();
        $isLocalhost = in_array($ip, ['127.0.0.1', '::1']) || $ip === 'localhost';
        
        if ($isLocalhost) {
            return false;
        }
        
        return $this->siteKey !== '' && $this->secretKey !== '';
    }

    /**
     * Verifies the cf-turnstile-response token received from the form.
     *
     * @param  string $token     The value of the cf-turnstile-response POST field.
     * @param  string $remoteIp  Optional visitor IP for additional validation.
     * @return bool
     */
    public function verify(string $token, string $remoteIp = ''): bool
    {
        // If Turnstile is not configured, skip verification (do NOT block users).
        if (! $this->isConfigured()) {
            return true;
        }

        if ($token === '') {
            return false;
        }

        $payload = [
            'secret'   => $this->secretKey,
            'response' => $token,
        ];

        if ($remoteIp !== '') {
            $payload['remoteip'] = $remoteIp;
        }

        $curl = curl_init(self::VERIFY_URL);
        curl_setopt_array($curl, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($curl);
        $error    = curl_error($curl);
        curl_close($curl);

        if ($error !== '' || $response === false) {
            log_message('error', 'Turnstile cURL error: ' . $error);
            // On network errors, allow through to avoid blocking legitimate users.
            return true;
        }

        $data = json_decode($response, true);

        return isset($data['success']) && $data['success'] === true;
    }
}
