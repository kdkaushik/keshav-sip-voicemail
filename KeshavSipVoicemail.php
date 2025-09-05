<?php
/**
 * Keshav SIP Voicemail Server
 * Pure PHP implementation without external dependencies
 * 
 * @author Savita Rani <kdkaushik@gmail.com>
 * @website https://voipbuilder.com
 * @license MIT
 */

class KeshavSipVoicemailServer {
    private $socket;
    private $port = 5060;
    private $ip = '127.0.0.1';
    private $rtpPort = 10000;
    
    public function __construct($ip = '127.0.0.1', $port = 5060) {
        $this->ip = $ip;
        $this->port = $port;
        $this->socket = stream_socket_server("udp://{$this->ip}:{$this->port}", $errno, $errstr);
        if (!$this->socket) {
            throw new Exception("Failed to create SIP server: $errstr ($errno)");
        }
        echo "Keshav SIP Voicemail Server listening on {$this->ip}:{$this->port}\n";
    }
    
    public function listen() {
        while (true) {
            $buffer = stream_socket_recvfrom($this->socket, 4096, 0, $peer);
            
            if ($buffer && strpos($buffer, 'INVITE') === 0) {
                $this->handleInvite($buffer, $peer);
            } elseif ($buffer && strpos($buffer, 'ACK') === 0) {
                $this->handleAck($buffer, $peer);
            } elseif ($buffer && strpos($buffer, 'BYE') === 0) {
                $this->handleBye($buffer, $peer);
            }
        }
    }
    
    private function handleInvite($message, $peer) {
        $callId = $this->extractHeader($message, 'Call-ID');
        $fromHeader = $this->extractHeader($message, 'From');
        $cseq = $this->extractHeader($message, 'CSeq');
        
        // Send 180 Ringing
        $response = $this->buildResponse('180 Ringing', $callId, $fromHeader, $cseq);
        stream_socket_sendto($this->socket, $response, 0, $peer);
        
        // Send 200 OK with SDP
        $sdp = $this->buildSDP();
        $response = $this->buildResponse('200 OK', $callId, $fromHeader, $cseq, $sdp);
        stream_socket_sendto($this->socket, $response, 0, $peer);
        
        // Start RTP session
        $remoteIP = explode(':', $peer)[0];
        $this->startRTPSession($callId, $remoteIP);
    }
    
    private function handleAck($message, $peer) {
        $callId = $this->extractHeader($message, 'Call-ID');
        echo "Call established: {$callId}\n";
    }
    
    private function handleBye($message, $peer) {
        $callId = $this->extractHeader($message, 'Call-ID');
        $fromHeader = $this->extractHeader($message, 'From');
        $cseq = $this->extractHeader($message, 'CSeq');
        
        $response = $this->buildResponse('200 OK', $callId, $fromHeader, $cseq);
        stream_socket_sendto($this->socket, $response, 0, $peer);
        
        echo "Call ended: {$callId}\n";
    }
    
    private function extractHeader($message, $header) {
        preg_match("/{$header}:\s*(.+)/i", $message, $matches);
        return trim($matches[1] ?? '');
    }
    
    private function buildResponse($status, $callId, $from, $cseq, $sdp = '') {
        $response = "SIP/2.0 {$status}\r\n";
        $response .= "Via: SIP/2.0/UDP {$this->ip}:{$this->port}\r\n";
        $response .= "From: {$from}\r\n";
        $response .= "To: <sip:voicemail@{$this->ip}>;tag=" . uniqid() . "\r\n";
        $response .= "Call-ID: {$callId}\r\n";
        $response .= "CSeq: {$cseq}\r\n";
        $response .= "Contact: <sip:{$this->ip}:{$this->port}>\r\n";
        
        if ($sdp) {
            $response .= "Content-Type: application/sdp\r\n";
            $response .= "Content-Length: " . strlen($sdp) . "\r\n\r\n";
            $response .= $sdp;
        } else {
            $response .= "Content-Length: 0\r\n\r\n";
        }
        
        return $response;
    }
    
    private function buildSDP() {
        return "v=0\r\n" .
               "o=keshav-voicemail 0 0 IN IP4 {$this->ip}\r\n" .
               "s=Keshav Voicemail Session\r\n" .
               "c=IN IP4 {$this->ip}\r\n" .
               "t=0 0\r\n" .
               "m=audio {$this->rtpPort} RTP/AVP 0 8\r\n" .
               "a=rtpmap:0 PCMU/8000\r\n" .
               "a=rtpmap:8 PCMA/8000\r\n";
    }
    
    private function startRTPSession($callId, $remoteIP) {
        $pid = pcntl_fork();
        if ($pid == 0) {
            // Child process handles RTP
            $rtp = new KeshavRtpHandler($this->rtpPort, $remoteIP, $callId);
            $rtp->handleMedia();
            exit(0);
        }
    }
}

class KeshavRtpHandler {
    private $socket;
    private $port;
    private $remoteIP;
    private $callId;
    private $recording = [];
    
    public function __construct($port, $remoteIP, $callId) {
        $this->port = $port;
        $this->remoteIP = $remoteIP;
        $this->callId = $callId;
        $this->socket = stream_socket_server("udp://0.0.0.0:{$port}");
        
        // Create recordings directory
        if (!is_dir('recordings')) {
            mkdir('recordings', 0755, true);
        }
    }
    
    public function handleMedia() {
        // Play greeting and beep
        $this->playGreeting();
        
        // Record incoming audio
        $this->recordAudio();
        
        // Save recording
        $this->saveRecording();
    }
    
    private function playGreeting() {
        $greetingFile = 'sounds/greeting.wav';
        if (file_exists($greetingFile)) {
            $audioData = $this->loadWavFile($greetingFile);
            $this->sendRTPPackets($audioData);
        }
        
        // Send beep tone
        $beepData = $this->generateBeep();
        $this->sendRTPPackets($beepData);
    }
    
    private function recordAudio() {
        $silenceStart = null;
        $startTime = time();
        
        while (true) {
            $buffer = stream_socket_recvfrom($this->socket, 1024, STREAM_PEEK);
            
            if ($buffer && strlen($buffer) > 12) {
                // RTP packet received
                $buffer = stream_socket_recvfrom($this->socket, 1024);
                $payload = substr($buffer, 12); // Skip RTP header
                $this->recording[] = $payload;
                $silenceStart = null;
            } else {
                // No audio received
                if ($silenceStart === null) {
                    $silenceStart = time();
                } elseif (time() - $silenceStart >= 30) {
                    break; // 30 seconds silence
                }
            }
            
            // Max 5 minutes
            if (time() - $startTime >= 300) {
                break;
            }
            
            usleep(20000); // 20ms
        }
    }
    
    private function sendRTPPackets($audioData) {
        $sequenceNumber = 0;
        $timestamp = 0;
        $ssrc = rand(1, 0xFFFFFFFF);
        
        $rtpSocket = stream_socket_client("udp://{$this->remoteIP}:{$this->port}");
        
        foreach (array_chunk($audioData, 160) as $chunk) {
            $rtpHeader = pack('CCnNN', 
                0x80, // Version + flags
                0x00, // Payload type (PCMU)
                $sequenceNumber++,
                $timestamp,
                $ssrc
            );
            
            $packet = $rtpHeader . pack('C*', ...$chunk);
            fwrite($rtpSocket, $packet);
            
            $timestamp += 160;
            usleep(20000); // 20ms delay
        }
        
        fclose($rtpSocket);
    }
    
    private function loadWavFile($filename) {
        $data = file_get_contents($filename);
        // Skip WAV header (44 bytes) and return PCM data
        return array_values(unpack('C*', substr($data, 44)));
    }
    
    private function generateBeep() {
        $beep = [];
        for ($i = 0; $i < 8000; $i++) { // 1 second at 8kHz
            $beep[] = (int)(127 * sin(2 * M_PI * 1000 * $i / 8000)) + 128;
        }
        return $beep;
    }
    
    private function saveRecording() {
        if (!empty($this->recording)) {
            $filename = "recordings/{$this->callId}.raw";
            $wavFile = "recordings/{$this->callId}.wav";
            
            // Save raw audio
            file_put_contents($filename, implode('', array_map('chr', $this->recording)));
            
            // Convert to WAV
            $this->convertToWav($filename, $wavFile);
            
            echo "Recording saved: {$wavFile}\n";
        }
    }
    
    private function convertToWav($rawFile, $wavFile) {
        $rawData = file_get_contents($rawFile);
        $dataSize = strlen($rawData);
        
        $header = pack('V', 0x46464952) . // "RIFF"
                 pack('V', $dataSize + 36) . // File size
                 pack('V', 0x45564157) . // "WAVE"
                 pack('V', 0x20746d66) . // "fmt "
                 pack('V', 16) . // Format chunk size
                 pack('v', 1) . // PCM format
                 pack('v', 1) . // Mono
                 pack('V', 8000) . // Sample rate
                 pack('V', 8000) . // Byte rate
                 pack('v', 1) . // Block align
                 pack('v', 8) . // Bits per sample
                 pack('V', 0x61746164) . // "data"
                 pack('V', $dataSize); // Data size
        
        file_put_contents($wavFile, $header . $rawData);
        unlink($rawFile);
    }
}

class KeshavVoicemailManager {
    private $recordingsDir = 'recordings/';
    
    public function listRecordings() {
        $recordings = [];
        if (is_dir($this->recordingsDir)) {
            $files = glob($this->recordingsDir . '*.wav');
            foreach ($files as $file) {
                $recordings[] = [
                    'filename' => basename($file),
                    'path' => $file,
                    'size' => filesize($file),
                    'created' => filemtime($file)
                ];
            }
        }
        return $recordings;
    }
    
    public function deleteRecording($filename) {
        $filepath = $this->recordingsDir . $filename;
        if (file_exists($filepath)) {
            return unlink($filepath);
        }
        return false;
    }
}
?>