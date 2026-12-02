const assert = require('node:assert/strict');

global.window = global;
require('../../public/js/vendor/qrcode-encoder.js');

const payload = '00020101021238540010A00000072701240006971025011003383903220208QRIBFTTA'
    + '530370454062590005802VN62110807TXND1236304809F';
const qr = new global.LocalQRCode.QRCode(-1, global.LocalQRCode.ErrorCorrectLevel.M);
qr.addData(payload);
qr.make();

assert.ok(qr.getModuleCount() > 21);
assert.equal(qr.isDark(0, 0), true);
assert.equal(qr.isDark(3, 3), true);
console.log('Offline QR encoder generated a valid module grid.');
