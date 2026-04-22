<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\PayPalClient;

/**
 * Admin controller to view PayPal transaction history.
 * Fetches data directly from the PayPal Reporting API — nothing is stored locally.
 */
class PayPalTransactions extends BaseController
{
    public function index()
    {
        $paypal = new PayPalClient();

        $data = [
            'title'        => lang('App.paypal_transactions'),
            'transactions' => [],
            'totalPages'   => 1,
            'currentPage'  => 1,
            'startDate'    => '',
            'endDate'      => '',
            'error'        => null,
            'warning'      => null,
            'configured'   => $paypal->isConfigured(),
            'paypalMode'   => $paypal->getMode(),
        ];

        if (!$paypal->isConfigured()) {
            $data['error'] = lang('App.paypal_not_configured');
            return view('admin/paypal/index', $data);
        }

        // Date range — default to last 30 days
        $startDate = $this->request->getGet('start_date')
            ? date('Y-m-d', strtotime($this->request->getGet('start_date')))
            : date('Y-m-d', strtotime('-30 days'));

        $endDate = $this->request->getGet('end_date')
            ? date('Y-m-d', strtotime($this->request->getGet('end_date')))
            : date('Y-m-d');

        // Ensure end date is not in the future
        $today = date('Y-m-d');
        if ($endDate > $today) {
            $endDate = $today;
        }

        // Ensure start date is not after end date
        if ($startDate > $endDate) {
            $startDate = $endDate;
        }

        // PayPal API enforces max 31-day range — clamp automatically
        $start = new \DateTime($startDate);
        $end   = new \DateTime($endDate);
        $diff  = $start->diff($end)->days;

        if ($diff > 31) {
            // Adjust start date to be 31 days before end date
            $start = (clone $end)->modify('-31 days');
            $startDate = $start->format('Y-m-d');
            $data['warning'] = lang('App.paypal_date_range_clamped');
        }

        $page     = max(1, (int) ($this->request->getGet('page') ?? 1));
        $pageSize = 20;

        $data['startDate']   = $startDate;
        $data['endDate']     = $endDate;
        $data['currentPage'] = $page;

        try {
            // Use current UTC time for end_date if it's today, to avoid future timestamps
            $endDateTime = ($endDate === date('Y-m-d'))
                ? gmdate('Y-m-d\TH:i:s\Z')
                : $endDate . 'T23:59:59Z';

            $result = $paypal->listTransactions(
                $startDate . 'T00:00:00Z',
                $endDateTime,
                $page,
                $pageSize
            );

            // Check for structured error from PayPalClient
            if (!empty($result['error'])) {
                $errorMsg = $result['error_message'] ?? lang('App.paypal_fetch_error');
                $details  = $result['error_details'] ?? [];

                // Build a human-readable error
                $detailParts = [];
                foreach ($details as $detail) {
                    $field = $detail['field'] ?? '';
                    $issue = $detail['issue'] ?? '';
                    if ($field || $issue) {
                        $detailParts[] = ($field ? "[{$field}] " : '') . $issue;
                    }
                }

                $data['error'] = $errorMsg . (!empty($detailParts) ? ' — ' . implode('; ', $detailParts) : '');
                return view('admin/paypal/index', $data);
            }

            $data['transactions'] = $result['transaction_details'] ?? [];
            $totalItems           = $result['total_items'] ?? 0;
            $data['totalPages']   = max(1, (int) ceil($totalItems / $pageSize));
        } catch (\Throwable $e) {
            log_message('error', '[PayPal] Unexpected error: ' . $e->getMessage());
            $data['error'] = lang('App.paypal_unexpected_error');
        }

        return view('admin/paypal/index', $data);
    }
}
