<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AtomPaymentService
{
    protected string $merchantId;
    protected string $password;
    protected string $apiUrl;

    public function __construct()
    {
        $this->merchantId = config('services.atom.merchant_id', '');
        $this->password   = config('services.atom.password', '');
        $this->apiUrl     = config('services.atom.url', 'https://payment.atomtech.net/paynetz/epi/fts');
    }

    /**
     * Search and verify an Atom payment transaction status
     */
    public function verifyTransaction(string $transactionId, string $merchantTxnId, string $txnDate): array
    {
        try {
            $response = Http::asForm()->post($this->apiUrl, [
                'merchantId'    => $this->merchantId,
                'merchantTxnId' => $merchantTxnId,
                'txnId'         => $transactionId,
                'txnDate'       => $txnDate,
            ]);

            return [
                'success' => $response->successful(),
                'data'    => $response->json() ?? $response->body(),
            ];
        } catch (\Exception $e) {
            Log::error("Atom Payment verification error: " . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }
}
