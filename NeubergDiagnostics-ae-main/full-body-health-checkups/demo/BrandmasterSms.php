<?php

class BrandmasterSms
{
    private $userId;
    private $apiKey;
    private $senderId;
    private $apiUrl;
    private $password;

    public function __construct()
    {
        $this->userId   = 'neubergtr';
        $this->apiKey   = '1eb2dae6d58bbb96118e14910174cf6e4f62e17a';
        $this->senderId = 'NEUBERGDX';
        $this->password   = 'p6ReCx9c';
        $this->apiUrl   = 'https://web.brandmaster.ae/SMSApi/send';
    }

    public function sendOtp($mobile, $message)
    {
        $message = urlencode($message);

        $url = $this->apiUrl .
            '?userid=' . $this->userId .
            '&password=' . $this->password .
            '&sendMethod=quick' .
            '&mobile=' . $mobile .
            '&msg=' . $message .
            '&senderid=' . $this->senderId .
            '&msgType=text' .
            '&duplicatecheck=true' .
            '&output=json';

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'apikey: ' . $this->apiKey
            ],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT => 10
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            curl_close($ch);
            return false;
        }

        curl_close($ch);

        $result = json_decode($response, true);

        return isset($result['status']) && $result['status'] === 'success';
    }
}
