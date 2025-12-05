<?php
/**
 * Plugin Name: Judicial Aid Chatbot
 * Description: A multilingual chatbot about الإعانة العدلية في تونس (Judicial Aid in Tunisia).
 * Version: 1.0
 * Author: Webixia | Houssaini Slimen
 * License: GPL2
 */

if (!defined('ABSPATH')) exit; // Prevent direct access

// Register shortcode [aid_chatbot]
function aid_chatbot_shortcode() {
    ob_start(); ?>
    <style>
    /* Floating Chat Bubble Button */
    #aid-chatbot-button {
        position: fixed;
        bottom: 24px;
        right: 24px;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, #55a96d 0%, #4a9560 100%);
        color: white;
        cursor: pointer;
        box-shadow: 0 8px 24px rgba(85, 169, 109, 0.35);
        z-index: 9999;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    #aid-chatbot-button:hover {
        transform: scale(1.12);
        box-shadow: 0 12px 32px rgba(85, 169, 109, 0.45);
    }

    #aid-chatbot-button:active {
        transform: scale(0.96);
    }

    #aid-chatbot-button svg {
        display: block;
        width: 28px;
        height: 28px;
        stroke: white;
        fill: none;
    }

    /* Chat Window Container */
    #aid-chatbot {
        display: none;
        position: fixed;
        bottom: 100px;
        right: 24px;
        width: 420px;
        max-height: 600px;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        z-index: 9999;
        flex-direction: column;
        overflow: hidden;
        animation: slideUp 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        direction: rtl;
        text-align: right;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Header */
    #aid-chatbot-header {
        background: linear-gradient(135deg, #55a96d 0%, #4a9560 100%);
        color: white;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        flex-direction: row-reverse;
    }

    #aid-chatbot-header h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        letter-spacing: 0.3px;
        color:white;
    }

    #aid-chatbot-header .subtitle {
        font-size: 14px;
        opacity: 0.85;
        margin-top: 4px;
    }

    #aid-close-btn {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    #aid-close-btn:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    /* Messages Container */
    #aid-messages {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        background: #f8fafc;
    }

    #aid-messages::-webkit-scrollbar {
        width: 6px;
    }

    #aid-messages::-webkit-scrollbar-track {
        background: transparent;
    }

    #aid-messages::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }

    #aid-messages::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Message Bubble Styles */
    .aid-message {
        display: flex;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .aid-message.user {
        justify-content: flex-end;
    }

    .aid-message.bot {
        justify-content: flex-start;
    }

    .aid-message-bubble {
        max-width: 75%;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 14px;
        line-height: 1.5;
        word-wrap: break-word;
        direction: ltr;
        text-align: left;
    }

    .aid-message.user .aid-message-bubble {
        background: #55a96d;
        color: white;
        border-bottom-left-radius: 4px;
    }

    .aid-message.bot .aid-message-bubble {
        background: #e2e8f0;
        color: #1e293b;
        border-bottom-right-radius: 4px;
    }

    .aid-message.bot .aid-message-bubble a {
        color: #55a96d;
        text-decoration: none;
        font-weight: 500;
    }

    .aid-message.bot .aid-message-bubble a:hover {
        text-decoration: underline;
    }

    /* Loading Indicator */
    .aid-loading {
        display: flex;
        gap: 4px;
        align-items: center;
    }

    .aid-loading span {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #55a96d;
        animation: bounce 1.4s infinite;
    }

    .aid-loading span:nth-child(2) {
        animation-delay: 0.2s;
    }

    .aid-loading span:nth-child(3) {
        animation-delay: 0.4s;
    }

    @keyframes bounce {
        0%, 80%, 100% {
            opacity: 0.3;
            transform: translateY(0);
        }
        40% {
            opacity: 1;
            transform: translateY(-8px);
        }
    }

    /* Input Area */
    #aid-input-container {
        display: flex;
        gap: 8px;
        padding: 16px;
        background: white;
        border-top: 1px solid #e2e8f0;
    }

    #aid-input {
        flex: 1;
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.2s ease;
        resize: none;
        max-height: 100px;
        direction: ltr;
        text-align: left;
    }

    #aid-input:focus {
        outline: none;
        border-color: #55a96d;
        box-shadow: 0 0 0 3px rgba(85, 169, 109, 0.1);
    }

    #aid-input::placeholder {
        color: #94a3b8;
    }

    #aid-send-btn {
        background: #55a96d;
        color: white;
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    #aid-send-btn:hover:not(:disabled) {
        background: #4a9560;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(85, 169, 109, 0.3);
    }

    #aid-send-btn:active:not(:disabled) {
        transform: translateY(0);
    }

    #aid-send-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* Responsive Design */
    @media (max-width: 480px) {
        #aid-chatbot {
            width: calc(100vw - 32px);
            max-height: 70vh;
            bottom: 90px;
            right: 16px;
        }

        .aid-message-bubble {
            max-width: 85%;
        }
    }
    </style>

    <button id="aid-chatbot-button" aria-label="Open chat">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"></path>
            <circle cx="9" cy="10" r="1.5"></circle>
            <circle cx="15" cy="10" r="1.5"></circle>
            <path d="M9 15c1 1 2 1.5 3 1.5s2-.5 3-1.5"></path>
        </svg>
    </button>

    <div id="aid-chatbot" dir="rtl">
        <div id="aid-chatbot-header">
            <button id="aid-close-btn" aria-label="Close chat">✕</button>
            <div>
                <h3>الإعانة العدلية</h3>
                <div class="subtitle">مساعد قانوني ذكي</div>
            </div>
        </div>
        <div id="aid-messages"></div>
        <div id="aid-input-container">
            <input id="aid-input" type="text" placeholder="اكتب سؤالك هنا..." aria-label="Message input">
            <button id="aid-send-btn" aria-label="Send message">➤</button>
        </div>
    </div>

    <script>
    const lambdaUrl = "https://43plfadpnrocsedxq5m6hofkoe0rqoht.lambda-url.eu-central-1.on.aws/";

    async function sendMessageToLambda(message) {
        const res = await fetch(lambdaUrl, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ message })
        });
        return res.json();
    }

    document.addEventListener("DOMContentLoaded", () => {
        const chatBtn = document.getElementById("aid-chatbot-button");
        const closeBtn = document.getElementById("aid-close-btn");
        const chatbot = document.getElementById("aid-chatbot");
        const input = document.getElementById("aid-input");
        const sendBtn = document.getElementById("aid-send-btn");
        const messages = document.getElementById("aid-messages");

        function toggleChat() {
            const isOpen = chatbot.style.display !== "none";
            chatbot.style.display = isOpen ? "none" : "flex";
            if (!isOpen) {
                input.focus();
            }
        }

        chatBtn.addEventListener("click", toggleChat);
        closeBtn.addEventListener("click", toggleChat);

        async function sendMessage() {
            const userMsg = input.value.trim();
            if (!userMsg) return;

            const userMsgEl = document.createElement("div");
            userMsgEl.className = "aid-message user";
            userMsgEl.innerHTML = `<div class="aid-message-bubble">${escapeHtml(userMsg)}</div>`;
            messages.appendChild(userMsgEl);
            input.value = "";
            sendBtn.disabled = true;
            messages.scrollTop = messages.scrollHeight;

            const loadingEl = document.createElement("div");
            loadingEl.className = "aid-message bot";
            loadingEl.innerHTML = `<div class="aid-message-bubble"><div class="aid-loading"><span></span><span></span><span></span></div></div>`;
            messages.appendChild(loadingEl);
            messages.scrollTop = messages.scrollHeight;

            try {
                const data = await sendMessageToLambda(userMsg);
                loadingEl.remove();

                const botMsgEl = document.createElement("div");
                botMsgEl.className = "aid-message bot";
                botMsgEl.innerHTML = `<div class="aid-message-bubble">${escapeHtml(data.reply)}</div>`;
                messages.appendChild(botMsgEl);
            } catch (error) {
                loadingEl.remove();
                const errorEl = document.createElement("div");
                errorEl.className = "aid-message bot";
                errorEl.innerHTML = `<div class="aid-message-bubble">عذراً، حدث خطأ. يرجى المحاولة مرة أخرى.</div>`;
                messages.appendChild(errorEl);
            }

            sendBtn.disabled = false;
            messages.scrollTop = messages.scrollHeight;
            input.focus();
        }

        input.addEventListener("keypress", (e) => {
            if (e.key === "Enter" && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });

        sendBtn.addEventListener("click", sendMessage);

        function escapeHtml(text) {
            const div = document.createElement("div");
            div.textContent = text;
            return div.innerHTML;
        }
    });
    </script>
    <?php
    return ob_get_clean();
}

add_shortcode('aid_chatbot', 'aid_chatbot_shortcode');




### appear sitewide
add_action('wp_footer', function() {
    echo do_shortcode('[aid_chatbot]');
});
