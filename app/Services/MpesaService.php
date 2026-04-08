<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MpesaService
{
    public function getAccessToken()
{
    $response = Http::withBasicAuth(
        config('services.mpesa.key'),
        config('services.mpesa.secret')
    )->get('https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials');

    dd($response->json()); // 👈 ADD THIS
}

    public function stkPush($phone, $amount)
{
    $phone = '254' . substr($phone, -9);

    $accessToken = $this->getAccessToken();

    $timestamp = date('YmdHis');

    $password = base64_encode(
        config('services.mpesa.shortcode') .
        config('services.mpesa.passkey') .
        $timestamp
    );

    $response = Http::withToken($accessToken)
        ->post('https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest', [
            "BusinessShortCode" => config('services.mpesa.shortcode'),
            "Password" => $password,
            "Timestamp" => $timestamp,
            "TransactionType" => "CustomerPayBillOnline",
            "Amount" => (int) $amount,
            "PartyA" => $phone,
            "PartyB" => config('services.mpesa.shortcode'),
            "PhoneNumber" => $phone,
            "CallBackURL" => config('services.mpesa.callback'),
            "AccountReference" => "Ecommerce",
            "TransactionDesc" => "Payment"
        ]);

    //eturn $response->json();
}
}