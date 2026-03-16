(function () {
    const scriptTag =
        document.currentScript ||
        document.querySelector('script[src*="widget.js"]');
    const apiKey = scriptTag.getAttribute("data-api-key");
    const baseUrl = new URL(scriptTag.src).origin;

    // 1. Guest Persistence
    let guestId = localStorage.getItem("ai_chat_guest_id");
    if (!guestId) {
        guestId = "guest_" + Math.random().toString(36).substr(2, 9);
        localStorage.setItem("ai_chat_guest_id", guestId);
    }

    // 2. Load Settings & Initialize
    fetch(`${baseUrl}/api/v1/widget/settings?api_key=${apiKey}`)
        .then((res) => res.json())
        .then((settings) => {
            renderWidget(settings);
            initRealtime(settings);
        });

    function renderWidget(settings) {
        const primaryColor = settings.primary_color || "#f97316";

        // Inject Styles (Warm, cozy, rounded design)
        const style = document.createElement("style");
        style.innerHTML = `
            #ai-widget-container { position: fixed; bottom: 20px; right: 20px; z-index: 9999; font-family: 'Inter', sans-serif; }
            #ai-widget-launcher {
                width: 60px; height: 60px; border-radius: 30px; background: ${primaryColor};
                box-shadow: 0 4px 12px rgba(0,0,0,0.15); cursor: pointer; display: flex;
                align-items: center; justify-content: center; transition: transform 0.2s;
            }
            #ai-widget-launcher:hover { transform: scale(1.1); }
            #ai-widget-window {
                display: none; width: 350px; height: 500px; background: white;
                position: absolute; bottom: 80px; right: 0; border-radius: 20px;
                box-shadow: 0 8px 32px rgba(0,0,0,0.1); flex-direction: column; overflow: hidden;
            }
            #ai-widget-header { padding: 15px; background: ${primaryColor}; color: white; font-weight: bold; }
            #ai-widget-messages { flex: 1; overflow-y: auto; padding: 15px; background: #fffaf5; }
            .msg { margin-bottom: 10px; max-width: 80%; padding: 10px 14px; border-radius: 15px; font-size: 14px; }
            .msg-guest { background: ${primaryColor}; color: white; margin-left: auto; border-bottom-right-radius: 2px; }
            .msg-bot, .msg-human { background: #f3f4f6; color: #374151; margin-right: auto; border-bottom-left-radius: 2px; }
            .msg-human { border: 1px solid ${primaryColor}44; }
            #ai-widget-input-area { padding: 10px; border-top: 1px solid #eee; display: flex; }
            #ai-widget-input { flex: 1; border: none; padding: 8px; outline: none; }
        `;
        document.head.appendChild(style);

        // Inject HTML
        const container = document.createElement("div");
        container.id = "ai-widget-container";
        container.innerHTML = `
            <div id="ai-widget-window">
                <div id="ai-widget-header">${settings.title}</div>
                <div id="ai-widget-messages"></div>
                <div id="ai-widget-input-area">
                    <input id="ai-widget-input" placeholder="${settings.placeholder_text}">
                    <button id="ai-widget-send" style="color:${primaryColor}; font-weight:bold; background:none; border:none; cursor:pointer;">${settings.button_text}</button>
                </div>
            </div>
            <div id="ai-widget-launcher">
                <svg width="28" height="28" fill="white" viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>
            </div>
        `;
        document.body.appendChild(container);

        // UI Events
        const win = document.getElementById("ai-widget-window");
        document.getElementById("ai-widget-launcher").onclick = () =>
            (win.style.display =
                win.style.display === "flex" ? "none" : "flex");

        document.getElementById("ai-widget-send").onclick = sendMessage;
        document.getElementById("ai-widget-input").onkeyup = (e) =>
            e.key === "Enter" && sendMessage();
    }

    async function sendMessage() {
        const input = document.getElementById("ai-widget-input");
        const text = input.value.trim();
        if (!text) return;

        appendMessage(text, "guest");
        input.value = "";

        const res = await fetch(`${baseUrl}/api/v1/widget/chat`, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                api_key: apiKey,
                guest_id: guestId,
                message: text,
            }),
        });
        const data = await res.json();
        if (data.reply) appendMessage(data.reply, "bot");
    }

    function appendMessage(text, sender) {
        const msgDiv = document.createElement("div");
        msgDiv.className = `msg msg-${sender}`;
        msgDiv.innerText = text;
        const area = document.getElementById("ai-widget-messages");
        area.appendChild(msgDiv);
        area.scrollTop = area.scrollHeight;
    }

    // 3. Real-time Listening (Laravel Echo)
    function initRealtime(settings) {
        if (!window.Echo) return; // Ensure Echo is loaded on host site or bundled

        window.Echo.channel(`chat.${guestId}`).listen("MessageSent", (e) => {
            // If the message is from a real person, display it in the widget
            if (e.message.sender_type === "human") {
                appendMessage(e.message.message, "human");

                // Optional: Visual cue that a human has joined
                document.getElementById("ai-widget-header").innerText =
                    "💬 Support is Online";
            }
        });
    }
})();
