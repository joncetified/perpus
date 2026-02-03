<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Send a WhatsApp message.
     * Currently implementing a Mock/Log driver.
     *
     * @param string $phone
     * @param string $message
     * @return bool
     */
    public function send($phone, $message)
    {
        // This is where you would integrate with Fonnte, Twilio, or other WA Gateways.
        // For now, we simulate the sending by logging it.
        
        Log::info("================ WA NOTIFICATION ================");
        Log::info("To: " . $phone);
        Log::info("Message: " . $message);
        Log::info("=================================================");

        return true;
    }
}
