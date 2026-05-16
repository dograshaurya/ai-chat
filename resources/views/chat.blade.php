<!DOCTYPE html>
<html>
<head>
    <title>Laravel AI Chat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-slate-900 h-screen overflow-hidden">

<div class="flex h-screen">

    <div class="hidden md:flex w-72 bg-slate-950 border-r border-slate-800 p-6 flex-col">
        <h1 class="text-white text-2xl font-bold mb-4">
            AI SaaS Chat
        </h1>

        <p class="text-slate-400 text-sm">
            Laravel + OpenAI Integration
        </p>
    </div>

    <div class="flex-1 flex flex-col">

        <div id="chat-box" class="flex-1 overflow-y-auto p-6 space-y-5">

            <div class="flex justify-start">
                <div class="bg-slate-800 text-white px-5 py-4 rounded-2xl max-w-xl shadow-lg">
                    👋 Hello! Ask me anything.
                </div>
            </div>

        </div>

        <div class="p-5 border-t border-slate-800 bg-slate-950">

            <div class="flex gap-3">

                <input
                    id="message"
                    type="text"
                    placeholder="Ask AI anything..."
                    class="flex-1 bg-slate-800 text-white rounded-xl px-5 py-4 outline-none"
                >

                <button
                    onclick="sendMessage()"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 rounded-xl font-semibold"
                >
                    Send
                </button>

            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const messageInput =
        document.getElementById('message');

    messageInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });

});

async function sendMessage() {

    const input = document.getElementById('message');
    const message = input.value.trim();

    if (!message) return;

    const chatBox = document.getElementById('chat-box');

    chatBox.innerHTML += `
        <div class="flex justify-end">
            <div class="bg-indigo-600 text-white px-5 py-4 rounded-2xl max-w-xl shadow-lg">
                ${message}
            </div>
        </div>
    `;

    input.value = '';

    chatBox.innerHTML += `
        <div id="typing" class="flex justify-start">
            <div class="bg-slate-800 text-white px-5 py-4 rounded-2xl">
                Thinking...
            </div>
        </div>
    `;

    chatBox.scrollTop = chatBox.scrollHeight;

    const response = await fetch('/chat', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN':
                document.querySelector(
                    'meta[name="csrf-token"]'
                ).content
        },
        body: JSON.stringify({ message })
    });

    const data = await response.json();

    document.getElementById('typing')?.remove();

    chatBox.innerHTML += `
        <div class="flex justify-start">
            <div class="bg-slate-800 text-white px-5 py-4 rounded-2xl max-w-xl shadow-lg whitespace-pre-wrap">
                ${data.reply}
            </div>
        </div>
    `;

    chatBox.scrollTop = chatBox.scrollHeight;
}
</script>

</body>
</html>