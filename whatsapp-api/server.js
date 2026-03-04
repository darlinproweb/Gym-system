const express = require('express');
const { Client, LocalAuth } = require('whatsapp-web.js');
const qrcode = require('qrcode-terminal');
const cors = require('cors');

const app = express();
app.use(express.json());
app.use(cors());

let isClientReady = false;

// Initialize WhatsApp Client with LocalAuth to persist session (no need to rescan QR every time)
const client = new Client({
    authStrategy: new LocalAuth(),
    puppeteer: {
        executablePath: 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    },
    webVersionCache: {
        type: 'none' // Fixes LocalWebCache null reading error
    }
});

client.on('qr', (qr) => {
    // Generate and scan this code with your phone
    console.log('SCAN THE QR CODE WITH YOUR PHONE:');
    qrcode.generate(qr, { small: true });
});

client.on('ready', () => {
    isClientReady = true;
    console.log('✅ WhatsApp API is READY!');
});

client.on('auth_failure', msg => {
    console.error('AUTHENTICATION FAILURE', msg);
    isClientReady = false;
});

client.on('disconnected', (reason) => {
    console.log('Client was logged out', reason);
    isClientReady = false;
});

client.initialize();

// -- API ENDPOINTS --

// Check API status
app.get('/status', (req, res) => {
    res.json({ status: isClientReady ? 'Connected' : 'Disconnected or missing QR Scan' });
});

// Send message endpoint
app.post('/send', async (req, res) => {
    if (!isClientReady) {
        return res.status(500).json({ error: 'WhatsApp client is not ready. Have you scanned the QR code on the server?' });
    }

    let { phone, message } = req.body;

    if (!phone || !message) {
        return res.status(400).json({ error: 'Phone and message are required' });
    }

    try {
        // Format phone number (E.g. from 59178945612 to 59178945612@c.us)
        // Adjust stripping for generic numbers
        phone = phone.replace(/[^0-9]/g, '');
        const chatId = `${phone}@c.us`;

        // Check if number is registered on WhatsApp (optional but recommended)
        const isRegistered = await client.isRegisteredUser(chatId);

        if (!isRegistered) {
            return res.status(404).json({ error: 'Number is not registered on WhatsApp' });
        }

        // Send message
        await client.sendMessage(chatId, message);

        res.json({ success: true, message: 'Message sent successfully' });
    } catch (error) {
        console.error('Send Error:', error);
        res.status(500).json({ error: 'Failed to send message', details: error.toString() });
    }
});

// Start Express API on Port 3001
const PORT = 3001;
app.listen(PORT, () => {
    console.log(`🚀 Gimnasio WhatsApp API running on http://localhost:${PORT}`);
});
