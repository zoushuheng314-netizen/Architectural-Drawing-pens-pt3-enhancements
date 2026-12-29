<?php

class dashboardcontroller extends Controller {
    private $model;
    private $geminiApiKey = 'AQ.Ab8RN6ILXJ-1V5nCk557lF6VoAGrEQsCLDBoXwWDqQPfXAXr6Q';

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->requireAdmin();
        $this->model = $this->model("dashboardmodel");
    }

    private function requireAdmin() {
        $role = $_SESSION['user']['staff_role'] ?? '';
        if ($role !== 'Admin') {
            http_response_code(403);
            die('<div style="font-family:sans-serif;padding:40px;text-align:center;">
                    <h2 style="color:#dc3545;">403 - Access Denied</h2>
                    <p>You do not have permission to access the Dashboard.</p>
                    <a href="' . BASE_URL . '">Back to Home</a>
                 </div>');
        }
    }

    public function index() {
        $summary = $this->model->getSummary();
        $aiInsight = '';
        $aiError = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_ai'])) {
            $result = $this->callGemini($summary);
            if ($result['success']) {
                $aiInsight = $result['text'];
            } else {
                $aiError = $result['error'];
            }
        }

        $this->view("dashboard", [
            "summary" => $summary,
            "aiInsight" => $aiInsight,
            "aiError" => $aiError
        ]);
    }

    private function callGemini($summary) {
        if (empty($this->geminiApiKey) || $this->geminiApiKey === 'YOUR_GEMINI_API_KEY') {
            return [
                'success' => false,
                'error' => 'Please configure your Gemini API key in controllers/dashboardcontroller.php.'
            ];
        }

        $prompt = "You are a business analyst for an Architectural Drawing Pens store. "
                . "Analyze the following real-time database metrics and provide 3 concise, actionable recommendations "
                . "covering sales performance, inventory restocking, and growth opportunities. "
                . "Use clear bullet points and plain text (no markdown bold/headers).\n\n"
                . "Metrics JSON:\n" . json_encode($summary, JSON_PRETTY_PRINT);

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . urlencode($this->geminiApiKey);
        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ]
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($curlError) {
            return ['success' => false, 'error' => 'Connection error: ' . $curlError];
        }

        $decoded = json_decode($response, true);
        if ($httpCode !== 200) {
            $msg = $decoded['error']['message'] ?? ('API request failed with HTTP ' . $httpCode);
            return ['success' => false, 'error' => $msg];
        }

        $text = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? '';
        if (empty($text)) {
            return ['success' => false, 'error' => 'Empty response received from Gemini API.'];
        }

        return ['success' => true, 'text' => $text];
    }
}