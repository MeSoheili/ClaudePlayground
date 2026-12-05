// Demo: run with `node hello-world/hello.js`, then open http://localhost:3000
const http = require('http');

const server = http.createServer((req, res) => {
  res.writeHead(200, { 'Content-Type': 'text/plain; charset=utf-8' });
  res.end('Hello, World!\n');
});

server.listen(3000, () => console.log('Listening on http://localhost:3000'));
