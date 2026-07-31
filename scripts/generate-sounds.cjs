const fs = require('fs');
const path = require('path');

const SAMPLE_RATE = 44100;
const DURATION_SECONDS = 0.35;

function generateWav(frequency, outputPath) {
    const numSamples = Math.floor(SAMPLE_RATE * DURATION_SECONDS);
    const dataSize = numSamples * 2;
    const buffer = Buffer.alloc(44 + dataSize);

    buffer.write('RIFF', 0);
    buffer.writeUInt32LE(36 + dataSize, 4);
    buffer.write('WAVE', 8);
    buffer.write('fmt ', 12);
    buffer.writeUInt32LE(16, 16);
    buffer.writeUInt16LE(1, 20);
    buffer.writeUInt16LE(1, 22);
    buffer.writeUInt32LE(SAMPLE_RATE, 24);
    buffer.writeUInt32LE(SAMPLE_RATE * 2, 28);
    buffer.writeUInt16LE(2, 32);
    buffer.writeUInt16LE(16, 34);
    buffer.write('data', 36);
    buffer.writeUInt32LE(dataSize, 40);

    for (let i = 0; i < numSamples; i++) {
        const t = i / SAMPLE_RATE;
        const fadeIn = Math.min(1, t / 0.01);
        const fadeOut = Math.min(1, (DURATION_SECONDS - t) / 0.05);
        const envelope = Math.max(0, Math.min(fadeIn, fadeOut));
        const sample = Math.sin(2 * Math.PI * frequency * t) * 0.4 * envelope;
        const pcm = Math.max(-1, Math.min(1, sample));
        buffer.writeInt16LE(Math.round(pcm * 32767), 44 + i * 2);
    }

    fs.writeFileSync(outputPath, buffer);
    console.log(`${path.basename(outputPath)} -> ${frequency} Hz (${buffer.length} bytes)`);
}

const soundsDir = path.join(__dirname, 'public', 'sounds');
if (!fs.existsSync(soundsDir)) {
    fs.mkdirSync(soundsDir, { recursive: true });
}

generateWav(880, path.join(soundsDir, 'success.wav'));
generateWav(220, path.join(soundsDir, 'error.wav'));
generateWav(440, path.join(soundsDir, 'warning.wav'));
