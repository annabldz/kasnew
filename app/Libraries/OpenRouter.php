<?php

namespace App\Libraries;

class OpenRouter
{
    private $apiKey = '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';
    private $baseUrl = 'https://openrouter.ai/api/v1/chat/completions';

    public function sendMessage($message, $history = [])
    {
        $messages = [];

        // Add history
        foreach ($history as $chat) {
            $messages[] = ['role' => 'user', 'content' => $chat['message']];
            $messages[] = ['role' => 'assistant', 'content' => $chat['response']];
        }

        // Add current message
        $messages[] = ['role' => 'user', 'content' => $message];

        $data = [
            'model' => 'microsoft/wizardlm-2-8x22b',
            'messages' => $messages,
            'max_tokens' => 1000,
        ];

        $ch = curl_init($this->baseUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->apiKey,
            'Content-Type: application/json',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            return 'Sorry, there was an error processing your request. HTTP Code: ' . $httpCode;
        }

        if (!$response) {
            return 'Sorry, no response received from the AI service.';
        }

        $result = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return 'Sorry, there was an error parsing the AI response.';
        }

        return $result['choices'][0]['message']['content'] ?? 'No response from AI.';
    }
}
