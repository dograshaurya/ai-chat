<!DOCTYPE html>
<html>
<head>
    <title>Laravel AI Chat</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<h2>Ask AI</h2>

<input type="text" id="message" placeholder="Ask something">
<button onclick="askAI()">Ask</button>

<div id="response"></div>

<script>
async function askAI() {

    const message =
        document.getElementById('message').value;

    const response = await fetch('/ask-ai', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN':
                document.querySelector(
                    'meta[name="csrf-token"]'
                ).content
        },
        body: JSON.stringify({
            message: message
        })
    });

    const data = await response.json();

    document.getElementById('response')
        .innerHTML = data.reply;
}
</script>

</body>
</html>