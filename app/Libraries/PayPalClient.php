<?php

namespace App\Libraries;

/**
 * PayPal REST API v2 Client
 *
 * Handles OAuth2 authentication, order creation/capture,
 * and transaction listing via PayPal REST API directly (no SDK package needed).
 */
class PayPalClient
{
    private string $clientId;
    private string $clientSecret;
    private string $baseUrl;
    private string $currency;
    private string $mode;

    public function __construct()
    {
        $this->mode         = getenv('PAYPAL_MODE') ?: 'sandbox';
        $this->currency     = getenv('PAYPAL_CURRENCY') ?: 'EUR';

        if ($this->mode === 'live') {
            $this->clientId     = getenv('PAYPAL_LIVE_CLIENT_ID') ?: '';
            $this->clientSecret = getenv('PAYPAL_LIVE_CLIENT_SECRET') ?: '';
            $this->baseUrl      = 'https://api-m.paypal.com';
        } else {
            $this->clientId     = getenv('PAYPAL_SANDBOX_CLIENT_ID') ?: '';
            $this->clientSecret = getenv('PAYPAL_SANDBOX_CLIENT_SECRET') ?: '';
            $this->baseUrl      = 'https://api-m.sandbox.paypal.com';
        }
    }

    /**
     * Check if PayPal credentials are configured.
     */
    public function isConfigured(): bool
    {
        return !empty($this->clientId) && !empty($this->clientSecret);
    }

    /**
     * Get the client ID (safe to expose to front-end JS SDK).
     */
    public function getClientId(): string
    {
        return $this->clientId;
    }

    /**
     * Get the configured currency.
     */
    public function getCurrency(): string
    {
        return $this->currency;
    }

    /**
     * Get the current mode (sandbox / live).
     */
    public function getMode(): string
    {
        return $this->mode;
    }

    // ------------------------------------------------------------------
    // OAuth2 Access Token
    // ------------------------------------------------------------------

    /**
     * Obtain an OAuth2 access token from PayPal.
     *
     * @return string|null The access token, or null on failure.
     */
    private function getAccessToken(): ?string
    {
        $ch = curl_init("{$this->baseUrl}/v1/oauth2/token");

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => 'grant_type=client_credentials',
            CURLOPT_USERPWD        => "{$this->clientId}:{$this->clientSecret}",
            CURLOPT_HTTPHEADER     => [
                'Accept: application/json',
                'Accept-Language: en_US',
                'Content-Type: application/x-www-form-urlencoded',
            ],
            CURLOPT_TIMEOUT        => 30,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || $response === false) {
            log_message('error', '[PayPal] Failed to obtain access token. HTTP ' . $httpCode);
            return null;
        }

        $data = json_decode($response, true);
        return $data['access_token'] ?? null;
    }

    // ------------------------------------------------------------------
    // Orders API v2
    // ------------------------------------------------------------------

    /**
     * Create a PayPal order.
     *
     * @param float  $amount      The order total.
     * @param string $description A short description of the payment.
     * @return array|null          The full order response, or null on failure.
     */
    public function createOrder(float $amount, string $description = 'Payment'): ?array
    {
        $token = $this->getAccessToken();
        if (!$token) {
            return null;
        }

        $formattedAmount = number_format($amount, 2, '.', '');

        $payload = [
            'intent'         => 'CAPTURE',
            'purchase_units' => [
                [
                    'description' => mb_substr($description, 0, 127),
                    'amount'      => [
                        'currency_code' => $this->currency,
                        'value'         => $formattedAmount,
                    ],
                ],
            ],
        ];

        $ch = curl_init("{$this->baseUrl}/v2/checkout/orders");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => [
                "Authorization: Bearer {$token}",
                'Content-Type: application/json',
                'Prefer: return=representation',
            ],
            CURLOPT_TIMEOUT        => 30,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode < 200 || $httpCode >= 300 || $response === false) {
            log_message('error', '[PayPal] createOrder failed. HTTP ' . $httpCode . ' — ' . $response);
            return null;
        }

        return json_decode($response, true);
    }

    /**
     * Capture a previously approved PayPal order.
     *
     * @param string $orderId The PayPal order ID.
     * @return array|null      The capture result, or null on failure.
     */
    public function captureOrder(string $orderId): ?array
    {
        $token = $this->getAccessToken();
        if (!$token) {
            return null;
        }

        $ch = curl_init("{$this->baseUrl}/v2/checkout/orders/{$orderId}/capture");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => '{}',
            CURLOPT_HTTPHEADER     => [
                "Authorization: Bearer {$token}",
                'Content-Type: application/json',
                'Prefer: return=representation',
            ],
            CURLOPT_TIMEOUT        => 30,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode < 200 || $httpCode >= 300 || $response === false) {
            log_message('error', '[PayPal] captureOrder failed. HTTP ' . $httpCode . ' — ' . $response);
            return null;
        }

        return json_decode($response, true);
    }

    // ------------------------------------------------------------------
    // Transaction Search API (for admin dashboard)
    // ------------------------------------------------------------------

    /**
     * List transactions from PayPal for the given date range.
     *
     * Returns an associative array with either:
     *   - 'transaction_details', 'total_items', etc. on success
     *   - 'error' => true, 'error_message' => '...', 'error_details' => [...] on failure
     *
     * @param string $startDate ISO-8601 (e.g. 2025-01-01T00:00:00Z)
     * @param string $endDate   ISO-8601
     * @param int    $page      1-based page number
     * @param int    $pageSize  Number of results per page (max 500)
     * @return array
     */
    public function listTransactions(string $startDate, string $endDate, int $page = 1, int $pageSize = 20): array
    {
        $token = $this->getAccessToken();
        if (!$token) {
            return [
                'error'         => true,
                'error_message' => 'Failed to obtain PayPal access token. Check your API credentials.',
                'error_details' => [],
            ];
        }

        $params = [
            'start_date'         => $startDate,
            'end_date'           => $endDate,
            'page'               => $page,
            'page_size'          => min($pageSize, 500),
            'fields'             => 'all',
        ];

        // Build query string manually to avoid percent-encoding colons in ISO dates
        // PayPal API requires unencoded colons in date parameters
        $queryParts = [];
        foreach ($params as $key => $value) {
            $queryParts[] = $key . '=' . $value;
        }
        $query = implode('&', $queryParts);

        $ch = curl_init("{$this->baseUrl}/v1/reporting/transactions?" . $query);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                "Authorization: Bearer {$token}",
                'Content-Type: application/json',
            ],
            CURLOPT_TIMEOUT        => 30,
        ]);

        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false) {
            log_message('error', '[PayPal] listTransactions cURL error: ' . $curlError);
            return [
                'error'         => true,
                'error_message' => 'Network error communicating with PayPal: ' . $curlError,
                'error_details' => [],
            ];
        }

        if ($httpCode < 200 || $httpCode >= 300) {
            log_message('error', '[PayPal] listTransactions failed. HTTP ' . $httpCode . ' — ' . $response);

            $decoded = json_decode($response, true);
            $message = $decoded['message'] ?? ('PayPal API returned HTTP ' . $httpCode);
            $details = $decoded['details'] ?? [];

            return [
                'error'         => true,
                'error_message' => $message,
                'error_details' => $details,
            ];
        }

        $decoded = json_decode($response, true);

        return $decoded ?: [
            'error'         => true,
            'error_message' => 'Failed to parse PayPal response.',
            'error_details' => [],
        ];
    }
}