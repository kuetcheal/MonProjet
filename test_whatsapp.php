<?php

require_once __DIR__ . '/includes/whatsapp_helper.php';

echo "<h2>Test WhatsApp Template réservation</h2>";

$result = sendWhatsAppTemplateMessage(
    WHATSAPP_TEST_TO,
    'reservation_confirmation',
    'en',
    [
        [
            'type' => 'body',
            'parameters' => [
                ['type' => 'text', 'text' => 'Alex'],
                ['type' => 'text', 'text' => 'Douala → Yaoundé'],
                ['type' => 'text', 'text' => '25/01/2026 à 08:00'],
                ['type' => 'text', 'text' => 'RES-2026-001']
            ]
        ]
    ]
);

echo '<pre>';
print_r($result);
echo '</pre>';

logWhatsAppResult('test_reservation_confirmation', $result);