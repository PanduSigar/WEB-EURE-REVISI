const fs = require('node:fs');
const path = require('node:path');

const hotFile = path.resolve(__dirname, '..', 'public', 'hot');

if (fs.existsSync(hotFile)) {
    fs.rmSync(hotFile);
}
