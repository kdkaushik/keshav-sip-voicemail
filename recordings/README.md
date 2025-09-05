# Recordings Directory

This directory stores voicemail recordings in WAV format.

## File Naming Convention
- Format: `{CallID}.wav`
- Example: `1234567890abcdef.wav`

## File Details
- **Format:** WAV (PCM)
- **Sample Rate:** 8000 Hz
- **Channels:** Mono
- **Bit Depth:** 8 bit

## Automatic Cleanup
Recordings are automatically saved here when calls end. You can:
- Play recordings through the web interface
- Download files directly from this folder
- Delete old recordings to save space

## Security Note
Ensure this directory has proper permissions and is not publicly accessible via web server if containing sensitive voicemails.