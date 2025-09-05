# Installation Guide

## Quick Start

### Windows
1. Double-click `start.bat`
2. Access web interface: `http://localhost/keshav-sip-voicemail/web/`

### Linux/Mac
1. Run `./start.sh` or `bash start.sh`
2. Access web interface: `http://localhost/keshav-sip-voicemail/web/`

### Manual Start
```bash
php server.php
```

## Requirements

- PHP 7.4+ with CLI support
- Web server (Apache/Nginx/XAMPP)
- UDP ports 5060 and 10000+ available

## SIP Client Configuration

Configure your SIP phone/softphone to forward calls to:
```
sip:voicemail@127.0.0.1:5060
```

## Custom Greeting

1. Record your greeting as WAV file (8kHz, Mono, PCM)
2. Save as `sounds/greeting.wav`
3. Restart server

## Troubleshooting

**Port already in use:**
- Change port in `server.php`
- Kill existing processes on port 5060

**No recordings:**
- Check SIP client configuration
- Verify firewall allows UDP traffic
- Test with different codecs (PCMU/PCMA)

**Web interface not working:**
- Ensure web server is running
- Check file permissions
- Verify PHP is enabled