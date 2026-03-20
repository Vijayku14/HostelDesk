const http = require('http');
const data = JSON.stringify({name:'Test User',stream:'BCA',phone:'1234567890',email:'test@example.com',password:'pass123'});
const options = {
  hostname: 'localhost',
  port: 5000,
  path: '/api/auth/register/student',
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Content-Length': Buffer.byteLength(data),
  },
};

const req = http.request(options, (res) => {
  let body = '';
  res.on('data', (chunk) => body += chunk);
  res.on('end', () => {
    console.log('status', res.statusCode);
    console.log('body', body);
  });
});
req.on('error', (e) => console.error('ERROR', e.message));
req.write(data);
req.end();
