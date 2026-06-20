<?php

namespace PaymentGateway\MultiPayment\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use PaymentGateway\MultiPayment\Facades\PaymentGateway;
use PaymentGateway\MultiPayment\Events\PaymentSuccessful;
use PaymentGateway\MultiPayment\Events\PaymentFailed;

class PaymentWebhookController extends Controller
{
    /**
     * Handle XpressPay Callback.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function xpresspayCallback(Request $request)
    {
        $transactionId = $request->input('transactionId') ?? $request->query('transactionId');

        Log::info("XpressPay Callback received for transactionId: {$transactionId}");

        if (empty($transactionId)) {
            return response()->json(['status' => 'error', 'message' => 'Missing transactionId parameter'], 400);
        }

        try {
            $response = PaymentGateway::driver('xpresspay')->verifyTransaction($transactionId);

            if (isset($response['responseCode']) && $response['responseCode'] === '00') {
                $rawMetadata = $response['data']['metaData'] ?? [];
                $metadata = [];

                if (is_string($rawMetadata)) {
                    $rawMetadata = json_decode($rawMetadata, true) ?? [];
                }

                if (is_array($rawMetadata)) {
                    foreach ($rawMetadata as $item) {
                        $name = $item['name'] ?? $item['Name'] ?? null;
                        $value = $item['value'] ?? $item['Value'] ?? null;
                        if ($name !== null) {
                            $metadata[$name] = $value;
                        }
                    }
                }

                Log::info("XpressPay successful payment verified. Emitting PaymentSuccessful event for reference: {$transactionId}");
                event(new PaymentSuccessful('xpresspay', $transactionId, $metadata, $response));

                return response()->json([
                    'status' => 'success',
                    'message' => 'Payment verified successfully',
                    'metadata' => $metadata
                ], 200);
            }

            $message = $response['responseMessage'] ?? 'Verification failed';
            Log::warning("XpressPay callback verification failed for ID: {$transactionId}. Reason: {$message}");
            event(new PaymentFailed('xpresspay', $transactionId, $message, $response));

            return response()->json(['status' => 'error', 'message' => $message], 400);
        } catch (\Throwable $e) {
            Log::error("Exception in XpressPay callback: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Handle Upperlink Callback.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function upperlinkCallback(Request $request)
    {
        $reference = $request->input('reference') ?? $request->query('reference');

        Log::info("Upperlink Callback received for reference: {$reference}");

        if (empty($reference)) {
            return response()->json(['status' => 'error', 'message' => 'Missing reference parameter'], 400);
        }

        try {
            $response = PaymentGateway::driver('upperlink')->verifyTransaction($reference);

            if (isset($response['transactionStatus']) && $response['transactionStatus'] === '00') {
                $metaString = $response['meta'] ?? '{}';
                $metadata = json_decode($metaString, true) ?? [];

                Log::info("Upperlink successful payment verified. Emitting PaymentSuccessful event for reference: {$reference}");
                event(new PaymentSuccessful('upperlink', $reference, $metadata, $response));

                return response()->json([
                    'status' => 'success',
                    'message' => 'Payment verified successfully',
                    'metadata' => $metadata
                ], 200);
            }

            $message = $response['message'] ?? 'Verification failed';
            Log::warning("Upperlink callback verification failed for reference: {$reference}. Reason: {$message}");
            event(new PaymentFailed('upperlink', $reference, $message, $response));

            return response()->json(['status' => 'error', 'message' => $message], 400);
        } catch (\Throwable $e) {
            Log::error("Exception in Upperlink callback: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Handle XpressPay Webhook (Server-to-Server).
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function xpresspayWebhook(Request $request)
    {
        Log::info("XpressPay Webhook received. Payload: " . json_encode($request->all()));

        $transactionId = $request->input('TransactionId');

        if (empty($transactionId)) {
            return response()->json(['status' => 'error', 'message' => 'Missing TransactionId in webhook'], 400);
        }

        // Safety sleep to avoid race conditions with user redirect / callback
        $sleepSeconds = config('payment-gateway.webhook_sleep_seconds', 5);
        if ($sleepSeconds > 0) {
            sleep($sleepSeconds);
        }

        try {
            $response = PaymentGateway::driver('xpresspay')->verifyTransaction($transactionId);

            if (isset($response['responseCode']) && $response['responseCode'] === '00') {
                $rawMetadata = $response['data']['metaData'] ?? [];
                $metadata = [];

                if (is_string($rawMetadata)) {
                    $rawMetadata = json_decode($rawMetadata, true) ?? [];
                }

                if (is_array($rawMetadata)) {
                    foreach ($rawMetadata as $item) {
                        $name = $item['name'] ?? $item['Name'] ?? null;
                        $value = $item['value'] ?? $item['Value'] ?? null;
                        if ($name !== null) {
                            $metadata[$name] = $value;
                        }
                    }
                }

                Log::info("XpressPay webhook verified. Emitting PaymentSuccessful event for reference: {$transactionId}");
                event(new PaymentSuccessful('xpresspay', $transactionId, $metadata, $response));

                return response()->json(['status' => 'success', 'message' => 'Webhook processed successfully'], 200);
            }

            $message = $response['responseMessage'] ?? 'Verification failed';
            Log::warning("XpressPay webhook verification failed for ID: {$transactionId}");
            event(new PaymentFailed('xpresspay', $transactionId, $message, $response));

            return response()->json(['status' => 'failed', 'message' => $message], 400);
        } catch (\Throwable $e) {
            Log::error("Exception in XpressPay webhook: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Handle Upperlink Webhook (Server-to-Server).
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function upperlinkWebhook(Request $request)
    {
        Log::info("Upperlink Webhook received. Payload: " . json_encode($request->all()));

        $reference = $request->input('payGateRef');

        if (empty($reference)) {
            return response()->json(['status' => 'error', 'message' => 'Missing payGateRef in webhook'], 400);
        }

        // Safety sleep to avoid race conditions with user redirect / callback
        $sleepSeconds = config('payment-gateway.webhook_sleep_seconds', 5);
        if ($sleepSeconds > 0) {
            sleep($sleepSeconds);
        }

        try {
            $response = PaymentGateway::driver('upperlink')->verifyTransaction($reference);

            if (isset($response['transactionStatus']) && $response['transactionStatus'] === '00') {
                $metaString = $response['meta'] ?? '{}';
                $metadata = json_decode($metaString, true) ?? [];

                Log::info("Upperlink webhook verified. Emitting PaymentSuccessful event for reference: {$reference}");
                event(new PaymentSuccessful('upperlink', $reference, $metadata, $response));

                return response()->json(['status' => 'success', 'message' => 'Webhook processed successfully'], 200);
            }

            $message = $response['message'] ?? 'Verification failed';
            Log::warning("Upperlink webhook verification failed for reference: {$reference}");
            event(new PaymentFailed('upperlink', $reference, $message, $response));

            return response()->json(['status' => 'failed', 'message' => $message], 400);
        } catch (\Throwable $e) {
            Log::error("Exception in Upperlink webhook: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
