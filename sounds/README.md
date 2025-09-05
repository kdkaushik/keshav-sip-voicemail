# Audio Files Directory

Place your custom greeting audio file here:

## Required Format
- **Filename:** `greeting.wav`
- **Format:** WAV (PCM)
- **Sample Rate:** 8000 Hz
- **Channels:** Mono (1 channel)
- **Bit Depth:** 8 or 16 bit

## Example Greeting Script
"Hello, you have reached [Your Name]. I'm not available to take your call right now. Please leave a detailed message after the beep, and I'll get back to you as soon as possible. Thank you."

## Recording Tips
- Keep it under 10 seconds
- Speak clearly and at normal pace
- Record in quiet environment
- Test playback before using

## Converting Audio Files
Use FFmpeg to convert existing audio:
```bash
ffmpeg -i input.mp3 -ar 8000 -ac 1 -f wav greeting.wav
```

If no greeting.wav file is found, the system will only play a beep tone before recording.