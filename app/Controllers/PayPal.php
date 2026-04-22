<?php

namespace App\Controllers;

use App\Libraries\PayPalClient;

/**
 * Public PayPal endpoints consumed by the front-end JS SDK.
 *
 * Routes:
 *   POST /paypal/create-order   — creates an order and returns { id }
 *   POST /paypal/capture-order  — captures an approved order and returns the result
 */
class PayPal extends BaseController
{
    /**
     * Create a PayPal order (called from the JS Buttons SDK).
     * Expects JSON body: { "amount": 100.00, "description": "..." }
     */
    public function createOrder()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }

        $json = $this->request->getJSON(true);

        $amount      = (float) ($json['amount'] ?? 0);
        $description = trim((string) ($json['description'] ?? 'Paiement'));

        if ($amount <= 0) {
            return $this->response->setStatusCode(422)->setJSON([
                'error' => 'Invalid amount.',
            ]);
        }

        $paypal = new PayPalClient();

        if (!$paypal->isConfigured()) {
            return $this->response->setStatusCode(500)->setJSON([
                'error' => 'PayPal is not configured.',
            ]);
        }

        $order = $paypal->createOrder($amount, $description);

        if (!$order || empty($order['id'])) {
            return $this->response->setStatusCode(500)->setJSON([
                'error' => 'Unable to create PayPal order.',
            ]);
        }

        return $this->response->setJSON(['id' => $order['id']]);
    }

    /**
     * Capture a PayPal order after buyer approval.
     * Expects JSON body: { "orderID": "XXXXX" }
     */
    public function captureOrder()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }

        $json = $this->request->getJSON(true);

        $orderId = trim((string) ($json['orderID'] ?? ''));

        if ($orderId === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'error' => 'Missing order ID.',
            ]);
        }

        // Validate orderId format — PayPal order IDs are alphanumeric
        if (!preg_match('/^[A-Z0-9]+$/i', $orderId)) {
            return $this->response->setStatusCode(422)->setJSON([
                'error' => 'Invalid order ID format.',
            ]);
        }

        $paypal = new PayPalClient();

        if (!$paypal->isConfigured()) {
            return $this->response->setStatusCode(500)->setJSON([
                'error' => 'PayPal is not configured.',
            ]);
        }

        $result = $paypal->captureOrder($orderId);

        if (!$result) {
            return $this->response->setStatusCode(500)->setJSON([
                'error' => 'Unable to capture PayPal order.',
            ]);
        }

        // Log the activity
        if (function_exists('log_activity')) {
            $capturedAmount = $result['purchase_units'][0]['payments']['captures'][0]['amount']['value'] ?? '?';
            $currency       = $result['purchase_units'][0]['payments']['captures'][0]['amount']['currency_code'] ?? '';
            log_activity('PayPal Payment', "Captured payment {$capturedAmount} {$currency} — Order {$orderId}");
        }

        return $this->response->setJSON([
            'status'  => $result['status'] ?? 'UNKNOWN',
            'id'      => $result['id'] ?? $orderId,
            'details' => $result,
        ]);
    }
}
