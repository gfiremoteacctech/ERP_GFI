<?php 

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;


class WhatsAppServices
{
    private $client;
    private $baseUrl;
    private $token;

    public function __construct()
    {
        $this->client = new Client();
        $this->baseUrl = config('whatsapp.api_url', 'http://localhost:3001/api');
        $this->token = null;
    }

    public function login($username=null, $password=null){
        try{
            $username = $username ?? config('whatsapp.username');
            $password = $password ?? config('whatsapp.password');

            $response =$this->client->post($this->baseUrl.'/login', [
                'json' => [
                    'username' => $username,
                    'password' => $password
                ]
            ]);

            $data = json_decode($response->getBody(), true);
            $this->token = $data['token'];
            return $data;
        }catch(RequestException $e){
           Log::error('WhatsApp login failed: ' . $e->getMessage());
            throw new \Exception('Login failed: ' . $e->getMessage());
        }
    }

    public function getStatus(){
        try{

            if(!$this->token){
                $this->login();
            }

            $response = $this->client->get($this->baseUrl.'/status', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->token
                ]
            ]);

            return json_decode($response->getBody(), true);


        }catch(RequestException $e){
            Log::error('WhatsApp get status failed: ' . $e->getMessage());
            throw new \Exception('Get status failed: ' . $e->getMessage());
        }
    }

     private function formatPhoneNumber($number)
    {
        // Remove all non-numeric characters
        $number = preg_replace('/[^0-9]/', '', $number);
        
        // Remove leading zeros and add country code if needed
        if (substr($number, 0, 1) === '0') {
            $number = '62' . substr($number, 1);
        }
        
        // Ensure it starts with country code
        if (!preg_match('/^62/', $number)) {
            $number = '62' . $number;
        }
        
        return $number;
    }


    public function sendMessage($to, $message){
        try{

            if(!$this->token){
                $this->login();
            }

            $formattedNumber = $this->formatPhoneNumber($to);

            $response = $this->client->post($this->baseUrl.'/send-message', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->token,
                    'Content-Type' =>'application/json'
                ],
                'json' => [
                    'number' => $to,
                    'message' => $message
                ]
            ]);

            return json_decode($response->getBody(), true);

            Log::info('WhatsApp message sent', [
                'number'=> $to,
                'formatted_number' => $formattedNumber,
                'message' => substr($message, 0, 100). '...'
            ]);

            return $result;

        }catch(RequestException $e){
            $errorBody = null;
            if ($e->hasResponse()) {
                $errorBody = json_decode($e->getResponse()->getBody(), true);
            }
            
            Log::error('WhatsApp send message failed', [
                'number' => $to,
                'formatted_number' => $formattedNumber ?? null,
                'error_code' => $e->getCode(),
                'error_body' => $errorBody,
                'error_message' => $e->getMessage()
            ]);
            
            $errorMessage = $errorBody['error'] ?? $e->getMessage();
            throw new \Exception($errorMessage);
            
            throw new \Exception($error['error'] ?? 'Send message failed');
        }
    }

    public function logout(){
        try{

            if(!$this->token){
                return true ;
            }

            $response = $this->client->post($this->baseUrl.'/logout', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->token
                ]
            ]);

            $this->token = null;
            return json_decode($response->getBody(), true);

        }catch(RequestException $e){
            Log::error('WhatsApp logout failed: ' . $e->getMessage());
            throw new \Exception('Logout failed: ' . $e->getMessage());
            return false;
        }
    }
}



