# 🎙️ Keshav SIP Voicemail Server

A pure PHP SIP voicemail system that handles SIP calls and RTP media streams without external dependencies. This voicemail system can be integratd with any SIP based calling system like Asterisk, OpenSips, 3CX, Twilio, Telynx, Grandstream devices, kamailio etc.
This voicemail syetem can also be integrated with any website to provide voicemail service and answer customers calls.

## 🚀 Features

- **Pure PHP Implementation** - No external libraries or Asterisk required
- **SIP Protocol Support** - Handles INVITE, ACK, BYE messages
- **RTP Media Streaming** - Direct audio processing and recording
- **Automatic Greeting** - Plays custom greeting message and beep
- **Smart Recording** - 30-second silence detection, 5-minute max duration
- **Web Interface** - Manage recordings through browser
- **WAV File Output** - Standard audio format for playback

## 📋 Requirements

- PHP 7.4+ with CLI support
- UDP port 5060 available for SIP
- UDP port 10000+ available for RTP
- Web server (Apache/Nginx) for web interface

## 🛠️ Installation

1. **Clone the repository:**
```bash
git clone https://github.com/kdkaushik/keshav-sip-voicemail.git
cd keshav-sip-voicemail
```

2. **Create required directories:**
```bash
mkdir recordings sounds
```

3. **Start the SIP server:**
```bash
php server.php
```

4. **Access web interface:**
```
http://localhost/keshav-sip-voicemail/web/
```

## 🎯 Usage

### Starting the Server
```bash
php server.php
```

The server will listen on:
- **SIP:** UDP port 5060
- **RTP:** UDP port 10000+

### SIP Configuration
Configure your SIP client or PBX to forward calls to:
```
sip:voicemail@127.0.0.1:5060
```

### Custom Greeting
Place your greeting audio file at:
```
sounds/greeting.wav
```
Format: WAV, 8kHz, Mono, PCM

## 📁 Project Structure

```
keshav-sip-voicemail/
├── KeshavSipVoicemail.php    # Main SIP/RTP classes
├── server.php                # Server launcher
├── web/
│   └── index.php            # Web management interface
├── recordings/              # Voicemail recordings (auto-created)
├── sounds/                  # Audio files (auto-created)
├── README.md               # This file
├── LICENSE                 # MIT License
└── composer.json          # Package information
```

## 🔧 Configuration

Edit `server.php` to change default settings:

```php
$config = [
    'ip' => '127.0.0.1',    # SIP server IP
    'port' => 5060          # SIP server port
];
```

## 📞 How It Works

1. **SIP INVITE** received → Server responds with 180 Ringing, then 200 OK
2. **RTP Session** established → Plays greeting message and beep tone
3. **Audio Recording** starts → Records caller's message
4. **Silence Detection** → Automatically ends call after 30 seconds of silence
5. **File Conversion** → Saves recording as WAV file
6. **Web Interface** → View and manage recordings

## 🎵 Audio Processing

- **Greeting Playback:** Converts WAV to RTP packets (PCMU/PCMA)
- **Beep Generation:** Synthesized 1kHz tone
- **Recording:** Captures RTP payload and converts to WAV
- **Silence Detection:** Monitors audio activity levels

## 🌐 Web Interface Features

- **Recording List:** View all voicemail recordings
- **Audio Playback:** Built-in HTML5 audio player
- **File Management:** Delete unwanted recordings
- **File Information:** Size, creation date, duration

## 🔒 Security Considerations

- **Network Access:** Ensure proper firewall configuration
- **File Permissions:** Secure recordings directory
- **Input Validation:** All SIP headers are sanitized
- **Resource Limits:** Built-in call duration limits

## 🐛 Troubleshooting

### Common Issues

**"Failed to create SIP server"**
- Check if port 5060 is available
- Run as administrator if needed
- Verify firewall settings

**"No audio in recordings"**
- Check RTP port availability (10000+)
- Verify SIP client codec support (PCMU/PCMA)
- Test with different SIP clients

**"Web interface not accessible"**
- Ensure web server is running
- Check file permissions
- Verify PHP configuration

### Debug Mode
Enable verbose logging by adding to `server.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 📈 Performance

- **Concurrent Calls:** Supports multiple simultaneous calls
- **Memory Usage:** ~2MB per active call
- **CPU Usage:** Minimal overhead for audio processing
- **Storage:** ~1MB per minute of recording

## 🤝 Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Author

**Savita Rani**
- 🌐 Website: [voipbuilder.com](https://voipbuilder.com)
- 📧 Email: kdkaushik@gmail.com
- 💼 Upwork: [Savita Rani](https://www.upwork.com/freelancers/savi)
- 🏆 VoIP Expert | 15+ Years Experience
- 🎓 3CX & Grandstream Certified

## 🙏 Acknowledgments

- Built for the VoIP community
- Inspired by real-world telephony needs
- Designed for simplicity and reliability

---

**⭐ Star this repository if you find it useful!**
