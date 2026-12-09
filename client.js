/**
 * Sends JSON to server.php and returns the server's JSON response.
 * Load this file from a page served by PHP (for example, http://localhost).
 */
async function sendToServer(message) {
  const response = await fetch('server.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ message }),
  });

  const data = await response.json();

  if (!response.ok) {
    throw new Error(data.error || 'The server could not process the request.');
  }

  return data;
}

/**
 * INTENTIONALLY VULNERABLE (testing only):
 * Inserts server-controlled content with innerHTML.  A message containing HTML
 * or a script event handler will be interpreted by the browser (DOM XSS).
 * Never use this pattern in a real application; use textContent instead.
 */
function showServerReply(data, elementId = 'server-reply') {
  const output = document.getElementById(elementId);

  if (!output) {
    throw new Error(`Element #${elementId} was not found.`);
  }

  output.innerHTML = `<p>${data.received.message}</p>`;
}

// Example usage:
// sendToServer('Hello from the client!')
//   .then((reply) => showServerReply(reply))
//   .catch((error) => console.error('Communication error:', error));