const { Client, LocalAuth } = require('whatsapp-web.js');
try {
    const client = new Client({
        authStrategy: new LocalAuth(),
        puppeteer: {
            executablePath: 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
            args: ['--no-sandbox', '--disable-setuid-sandbox']
        },
        webVersionCache: { type: 'none' }
    });

    client.initialize().catch(e => {
        console.error("INITIALIZE ERROR:", e.stack || e);
    });
} catch (e) {
    console.error("SYNC ERROR:", e.stack || e);
}
