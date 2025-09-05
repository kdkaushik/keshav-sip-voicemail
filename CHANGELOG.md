# Changelog

All notable changes to the Keshav SIP Voicemail project will be documented in this file.

## [1.0.0] - 2024-12-28

### Added
- Initial release of Keshav SIP Voicemail Server
- Pure PHP SIP protocol implementation
- RTP media stream handling
- Automatic voicemail recording with silence detection
- Web-based management interface
- WAV file conversion and storage
- Custom greeting message support
- 30-second silence timeout
- 5-minute maximum recording duration
- Multi-call support with forked processes

### Features
- **KeshavSipVoicemailServer** - Main SIP server class
- **KeshavRtpHandler** - RTP media processing
- **KeshavVoicemailManager** - Recording management
- Web interface for playback and deletion
- Automatic beep tone generation
- Standard WAV file output format

### Technical Details
- SIP/2.0 protocol compliance
- RTP/AVP media transport
- PCMU/PCMA codec support
- Stream-based socket implementation
- No external dependencies required

### Author
- Savita Rani (kdkaushik@gmail.com)
- Website: https://voipbuilder.com
- Upwork: https://www.upwork.com/freelancers/savi
- 15+ years VoIP expertise
- 3CX & Grandstream certified