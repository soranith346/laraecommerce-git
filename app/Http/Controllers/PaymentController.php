<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductCart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function checkout(Request $request, $id)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'address'       => 'required|string',
            'quantity'      => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($id);

        $quantity = (int) $request->quantity;
        $totalAmount = (float) $product->price * $quantity;

        // Find existing pending order belonging to this user
        $order = Order::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->latest()
            ->first();

        if ($order) {
            $order->update([
                'customer_name'    => $request->customer_name,
                'total_amount'     => $totalAmount,
                'receiver_address' => $request->address,
                'receiver_phone'   => $request->phone,
            ]);

            $orderItem = OrderItem::where('order_id', $order->id)
                ->first();

            if ($orderItem) {
                $orderItem->update([
                    'product_id' => $product->id,
                    'quantity'   => $quantity,
                    'price'      => $product->price,
                ]);
            } else {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $product->id,
                    'quantity'   => $quantity,
                    'price'      => $product->price,
                ]);
            }
        } else {
            $order = Order::create([
                'user_id'          => Auth::id(),
                'customer_name'    => $request->customer_name,
                'total_amount'     => $totalAmount,
                'status'           => 'pending',
                'receiver_address' => $request->address,
                'receiver_phone'   => $request->phone,
            ]);

            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $product->id,
                'quantity'   => $quantity,
                'price'      => $product->price,
            ]);
        }

        // ABA PayWay Configuration
        $merchantId = (string) config('services.payway.merchant_id');
        $hmacKey = (string) config('services.payway.public_key');
        $purchaseUrl = (string) config('services.payway.purchase_url');

        if (
            $merchantId === '' ||
            $hmacKey === '' ||
            $purchaseUrl === ''
        ) {
            Log::error('ABA PayWay configuration is missing.');

            return back()
                ->withInput()
                ->with('error', 'ABA PayWay configuration is missing.');
        }

        // Request time in UTC
        $reqTime = now('UTC')->format('YmdHis');

        // Generate unique transaction ID (20 characters)
        $orderPart = substr(
            str_pad((string) $order->id, 7, '0', STR_PAD_LEFT),
            -7
        );

        $tranId = 'O' . $orderPart . Str::upper(Str::random(12));

        // Payment information
        $amount = number_format($totalAmount, 2, '.', '');

        $nameParts = preg_split(
            '/\s+/',
            trim($request->customer_name),
            2
        );

        $firstname = substr($nameParts[0] ?? 'Customer', 0, 100);
        $lastname = substr($nameParts[1] ?? '', 0, 100);

        $email = substr(Auth::user()->email ?? '', 0, 50);

        // Keep phone empty because the previous request
        // returned ABA error: Invalid Phone Number.
        $phone = '';

        // Product items (Base64 encoded JSON)
        $items = base64_encode(json_encode([
            [
                'name'     => $product->product_name
                    ?? $product->name
                    ?? 'Product',
                'quantity' => $quantity,
                'price'    => (float) $product->price,
            ],
        ], JSON_UNESCAPED_UNICODE));

        // ABA PayWay parameters
        $shipping = '0.00';
        $type = 'purchase';

        // Request KHQR and ABA Deep Link
        $paymentOption = 'abapay_khqr_deeplink';

        $returnUrl = '';
        $cancelUrl = '';
        $continueSuccessUrl = '';
        $returnDeeplink = '';
        $currency = 'USD';
        $customFields = '';
        $returnParams = '';
        $payout = '';
        $lifetime = '30';
        $additionalParams = '';
        $googlePayToken = '';
        $skipSuccessPage = '';
        $creditNarration = '';
        $debitNarration = '';

        // Generate ABA PayWay HMAC SHA512 Hash
        $hashData =
            $reqTime .
            $merchantId .
            $tranId .
            $amount .
            $items .
            $shipping .
            $firstname .
            $lastname .
            $email .
            $phone .
            $type .
            $paymentOption .
            $returnUrl .
            $cancelUrl .
            $continueSuccessUrl .
            $returnDeeplink .
            $currency .
            $customFields .
            $returnParams .
            $payout .
            $lifetime .
            $additionalParams .
            $googlePayToken .
            $skipSuccessPage .
            $creditNarration .
            $debitNarration;

        $hash = base64_encode(
            hash_hmac('sha512', $hashData, $hmacKey, true)
        );

        // ABA PayWay Purchase Payload
        $paywayPayload = [
            'req_time'             => $reqTime,
            'merchant_id'          => $merchantId,
            'tran_id'              => $tranId,
            'amount'               => $amount,
            'items'                => $items,
            'shipping'             => $shipping,
            'firstname'            => $firstname,
            'lastname'             => $lastname,
            'email'                => $email,
            'phone'                => $phone,
            'type'                 => $type,
            'payment_option'       => $paymentOption,
            'return_url'           => $returnUrl,
            'cancel_url'           => $cancelUrl,
            'continue_success_url' => $continueSuccessUrl,
            'return_deeplink'      => $returnDeeplink,
            'currency'             => $currency,
            'custom_fields'        => $customFields,
            'return_params'        => $returnParams,
            'payout'               => $payout,
            'lifetime'             => $lifetime,
            'additional_params'    => $additionalParams,
            'google_pay_token'     => $googlePayToken,
            'skip_success_page'    => $skipSuccessPage,
            'credit_narration'     => $creditNarration,
            'debit_narration'      => $debitNarration,
            'hash'                 => $hash,
        ];

        // Send Purchase Request to ABA PayWay
        try {
            $response = Http::acceptJson()
                ->asMultipart()
                ->timeout(30)
                ->post($purchaseUrl, $paywayPayload);

            // Check HTTP response first
            if (!$response->successful()) {
                Log::error('ABA PayWay HTTP Error', [
                    'http_status' => $response->status(),
                    'tran_id' => $tranId,
                ]);

                return back()
                    ->withInput()
                    ->with('error', 'Unable to connect to ABA PayWay.');
            }

            // Decode JSON response
            $responseData = $response->json();

            // Make sure response is an array
            if (!is_array($responseData)) {
                Log::error('ABA PayWay Invalid Response', [
                    'http_status' => $response->status(),
                    'tran_id' => $tranId,
                ]);

                return back()
                    ->withInput()
                    ->with('error', 'Invalid response from ABA PayWay.');
            }

            // Log response fields without exposing QR data or secrets
            Log::info('ABA PayWay Purchase Response Debug', [
                'http_status' => $response->status(),
                'response_keys' => array_keys($responseData),

                'status' => data_get($responseData, 'status'),

                'qrString_exists' => !empty(
                    data_get($responseData, 'qrString')
                ),

                'qrImage_exists' => !empty(
                    data_get($responseData, 'qrImage')
                ),

                'qr_string_exists' => !empty(
                    data_get($responseData, 'qr_string')
                ),

                'deeplink_exists' => !empty(
                    data_get($responseData, 'abapay_deeplink')
                ),

                'checkout_qr_url_exists' => !empty(
                    data_get($responseData, 'checkout_qr_url')
                ),

                'tran_id' => $tranId,
            ]);

            // Check ABA response status
            $statusCode = (string) data_get(
                $responseData,
                'status.code',
                ''
            );

            if ($statusCode !== '00') {
                $errorMessage = data_get(
                    $responseData,
                    'status.message',
                    'Payment request failed.'
                );

                Log::error('ABA PayWay Payment Error', [
                    'tran_id' => $tranId,
                    'status_code' => $statusCode,
                    'message' => $errorMessage,
                ]);

                return back()
                    ->withInput()
                    ->with('error', $errorMessage);
            }

            // IMPORTANT:
            // ABA response uses camelCase: qrString and qrImage.
            // Support snake_case too, in case response format changes.

            $qrString = data_get($responseData, 'qrString')
                ?? data_get($responseData, 'qr_string');

            $qrImage = data_get($responseData, 'qrImage');

            $abaDeepLink = data_get(
                $responseData,
                'abapay_deeplink'
            );

            $checkoutQrUrl = data_get(
                $responseData,
                'checkout_qr_url'
            );

            // Make sure ABA returned usable payment information
            if (
                empty($qrImage) &&
                empty($qrString) &&
                empty($abaDeepLink) &&
                empty($checkoutQrUrl)
            ) {
                Log::error('ABA PayWay returned no QR information.', [
                    'tran_id' => $tranId,
                    'response_keys' => array_keys($responseData),
                ]);

                return back()
                    ->withInput()
                    ->with('error', 'ABA did not return QR information.');
            }

            // Display payment page
            return view('payment', [
                'order'         => $order,
                'order_id'      => $order->id,
                'product'       => $product,
                'quantity'      => $quantity,
                'amount'        => $totalAmount,
                'tran_id'       => $tranId,

                'qrImage'       => $qrImage,
                'qrString'      => $qrString,
                'abaDeepLink'   => $abaDeepLink,
                'checkoutQrUrl' => $checkoutQrUrl,

                'description'   => 'Payment for ' . (
                    $product->product_name
                    ?? $product->name
                    ?? 'Product'
                ),

                'count' => ProductCart::where(
                    'user_id',
                    Auth::id()
                )->sum('quantity'),
            ]);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('ABA PayWay Connection Error', [
                'message' => $e->getMessage(),
                'tran_id' => $tranId,
            ]);

            return back()
                ->withInput()
                ->with('error', 'Cannot connect to ABA PayWay. Please try again.');

        } catch (\Throwable $e) {
            Log::error('ABA PayWay Unexpected Error', [
                'message' => $e->getMessage(),
                'tran_id' => $tranId ?? null,
            ]);

            return back()
                ->withInput()
                ->with('error', 'An unexpected payment error occurred.');
        }
    }

    public function cancelOrder($id)
    {
        // User can only cancel their own pending order
        $order = Order::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->find($id);

        if (!$order) {
            return redirect()
                ->route('index')
                ->with('error', 'Order not found or cannot be cancelled.');
        }

        $order->update([
            'status' => 'cancelled',
        ]);

        $orderItem = OrderItem::where('order_id', $order->id)
            ->first();

        if ($orderItem && $orderItem->product_id) {
            return redirect()
                ->route('product.show', $orderItem->product_id)
                ->with('success', 'Order has been cancelled successfully.');
        }

        return redirect()
            ->route('allProduct')
            ->with('success', 'Order has been cancelled successfully.');
    }
}
