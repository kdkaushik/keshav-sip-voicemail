<?php
/**
 * Keshav SIP Voicemail Server Launcher
 * 
 * @author Savita Rani <kdkaushik@gmail.com>
 * @website https://voipbuilder.com
 */

require_once 'KeshavSipVoicemail.php';

// Configuration
$config = [
    'ip' => '127.0.0.1',
    'port' => 5060
];

try {
    echo "Starting Keshav SIP Voicemail Server...\n";
    echo "Author: Savita Rani (kdkaushik@gmail.com)\n";
    echo "Website: https://voipbuilder.com\n";
    echo "Upwork: https://www.upwork.com/freelancers/savi\n\n";
    
    $server = new KeshavSipVoicemailServer($config['ip'], $config['port']);
    $server->listen();
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>