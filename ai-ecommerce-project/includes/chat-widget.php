<!-- AI Chat Widget -->
<div id="ai-chat-widget" class="chat-widget">
    <button class="chat-toggle-btn" onclick="toggleChat()" id="chatBtn">
        <!-- Ears -->
        <div class="cat-ear cat-ear-left"></div>
        <div class="cat-ear cat-ear-right"></div>
        
        <!-- Fur -->
        <div class="cat-fur cat-fur-left"></div>
        <div class="cat-fur cat-fur-right"></div>
        
        <!-- Body -->
        <div class="cat-body"></div>
        <div class="cat-neck-fur"></div>
        
        <!-- Head -->
        <div class="cat-head">
            <div class="cat-face-inner"></div>
            <div class="cat-eyes">
                <div class="cat-eye"></div>
                <div class="cat-eye"></div>
            </div>
            <div class="cat-nose"></div>
            <div class="cat-mouth"></div>
        </div>
        
        <!-- Whiskers -->
        <div class="cat-whisker cat-whisker-left-1"></div>
        <div class="cat-whisker cat-whisker-left-2"></div>
        <div class="cat-whisker cat-whisker-left-3"></div>
        <div class="cat-whisker cat-whisker-right-1"></div>
        <div class="cat-whisker cat-whisker-right-2"></div>
        <div class="cat-whisker cat-whisker-right-3"></div>
        
        <!-- Paws -->
        <div class="cat-paws">
            <div class="cat-paw"></div>
            <div class="cat-paw"></div>
        </div>
        
        <!-- Tail -->
        <div class="cat-tail"></div>
    </button>
    
    <div class="chat-window" id="chatWindow">
        <div class="chat-header">
            <div class="chat-header-info">
                <i class="fas fa-robot"></i>
                <span>MFStore AI Assistant</span>
            </div>
            <button class="chat-close-btn" onclick="toggleChat()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="chat-messages" id="chatMessages">
            <div class="chat-message bot">
                <div class="message-content">
                    <p><strong>Hello! I'm your MFStore AI Assistant 🤖</strong></p>
                    <p style="margin-top:8px;">I can help you with:</p>
                    <ul style="margin-top:5px;">
                        <li>🔍 Search products & view details</li>
                        <li>📦 Track your order status</li>
                        <li>💳 Payment & checkout help</li>
                        <li>↩️ Returns & exchanges</li>
                        <li>📏 Size guides & fit help</li>
                        <li>😤 File a complaint</li>
                    </ul>
                    <p style="margin-top:10px; font-size:13px;">Just type your question or tell me what you need!</p>
                </div>
            </div>
        </div>
        
        <div class="chat-quick-actions">
            <button onclick="sendQuickMessage('Show me new arrivals')">🆕 New Arrivals</button>
            <button onclick="sendQuickMessage('Best sellers')">🔥 Best Sellers</button>
            <button onclick="sendQuickMessage('Track my order')">📦 Track Order</button>
            <button onclick="sendQuickMessage('File complaint')">😤 File Complaint</button>
            <button onclick="sendQuickMessage('Return policy')">↩️ Returns</button>
            <button onclick="sendQuickMessage('Free shipping')">🚚 Shipping</button>
        </div>
        
        <form class="chat-input-form" onsubmit="sendMessage(event)">
            <input type="text" id="chatInput" placeholder="Ask me anything..." autocomplete="off">
            <button type="submit">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </div>
</div>

<style>
.chat-widget {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 10000;
}

.chat-toggle-btn {
    width: 70px;
    height: 85px;
    background: transparent;
    border: none;
    cursor: pointer;
    position: relative;
    filter: drop-shadow(0 8px 25px rgba(0,0,0,0.5));
}

.chat-toggle-btn:hover {
    transform: scale(1.15);
}

.chat-toggle-btn:active {
    transform: scale(1.05);
}

/* GRAY CAT BUTTON */

/* Cat Ears - Gray */
.cat-ear {
    position: absolute;
    top: 8px;
    width: 0;
    height: 0;
    border-left: 14px solid transparent;
    border-right: 14px solid transparent;
    border-bottom: 22px solid #808080;
    z-index: 1;
}

.cat-ear-left {
    left: 8px;
    transform: rotate(-12deg);
}

.cat-ear-right {
    right: 8px;
    transform: rotate(12deg);
}

/* Inner ear - pink */
.cat-ear::after {
    content: '';
    position: absolute;
    top: 10px;
    left: -7px;
    width: 0;
    height: 0;
    border-left: 7px solid transparent;
    border-right: 7px solid transparent;
    border-bottom: 14px solid #FFB6C1;
}

/* Cat Head - Gray */
.cat-head {
    width: 68px;
    height: 58px;
    background: linear-gradient(180deg, #A0A0A0 0%, #696969 50%, #505050 100%);
    border-radius: 50% 50% 48% 48%;
    position: absolute;
    top: 22px;
    left: 3px;
    z-index: 2;
    box-shadow: inset -4px -4px 12px rgba(0,0,0,0.3), inset 2px 2px 6px rgba(255,255,255,0.1);
}

/* Long Gray Hair/Feathering */
.cat-fur {
    position: absolute;
    background: linear-gradient(90deg, #909090, #707070, #909090);
    z-index: 0;
}

/* Cheek fur */
.cat-fur-left {
    top: 45px;
    left: -8px;
    width: 20px;
    height: 30px;
    border-radius: 0 0 50% 50%;
    transform: rotate(-10deg);
    clip-path: polygon(0% 0%, 100% 20%, 80% 100%, 20% 80%);
}

.cat-fur-right {
    top: 45px;
    right: -8px;
    width: 20px;
    height: 30px;
    border-radius: 0 0 50% 50%;
    transform: rotate(10deg);
    clip-path: polygon(0% 20%, 100% 0%, 80% 80%, 20% 100%);
}

/* Neck fur */
.cat-neck-fur {
    top: 60px;
    left: 20px;
    width: 35px;
    height: 25px;
    background: linear-gradient(180deg, #858585, #707070);
    border-radius: 0 0 50% 50%;
    clip-path: polygon(20% 0%, 80% 0%, 100% 100%, 0% 100%);
    z-index: 0;
}

/* Inner face - lighter gray */
.cat-face-inner {
    width: 50px;
    height: 40px;
    background: linear-gradient(180deg, #B0B0B0 0%, #909090 100%);
    border-radius: 50% 50% 45% 45%;
    position: absolute;
    top: 35px;
    left: 9px;
    z-index: 3;
}

/* Nose */
.cat-nose {
    width: 12px;
    height: 10px;
    background: #FFB6C1;
    border-radius: 50% 50% 40% 40%;
    position: absolute;
    top: 48px;
    left: 32px;
    z-index: 5;
}

/* Mouth - w shape */
.cat-mouth {
    position: absolute;
    top: 54px;
    left: 28px;
    width: 22px;
    height: 10px;
    z-index: 5;
}

.cat-mouth::before,
.cat-mouth::after {
    content: '';
    position: absolute;
    width: 10px;
    height: 10px;
    border: 2px solid #505050;
    border-top: none;
    border-left: none;
    border-radius: 0 0 50% 50%;
    top: 0;
}

.cat-mouth::before {
    left: 0;
    transform: rotate(25deg);
}

.cat-mouth::after {
    right: 0;
    transform: rotate(-25deg);
}

/* Big Black Eyes */
.cat-eyes {
    position: absolute;
    top: 32px;
    left: 12px;
    display: flex;
    gap: 12px;
    z-index: 6;
}

.cat-eye {
    width: 20px;
    height: 24px;
    background: #0a0a0a;
    border-radius: 50%;
    position: relative;
    box-shadow: 0 0 3px rgba(0,0,0,0.8), inset 0 2px 4px rgba(255,255,255,0.15);
    animation: catBlink 4s ease-in-out infinite;
}

/* Eye shine/glint */
.cat-eye::before {
    content: '';
    position: absolute;
    top: 5px;
    left: 5px;
    width: 6px;
    height: 6px;
    background: #fff;
    border-radius: 50%;
    opacity: 0.95;
}

.cat-eye::after {
    content: '';
    position: absolute;
    top: 12px;
    left: 3px;
    width: 3px;
    height: 3px;
    background: #fff;
    border-radius: 50%;
    opacity: 0.5;
}

/* Whiskers - long gray */
.cat-whisker {
    position: absolute;
    height: 2px;
    background: #888;
    z-index: 4;
}

.cat-whisker-left-1 { top: 45px; left: -12px; width: 20px; transform: rotate(-8deg); }
.cat-whisker-left-2 { top: 52px; left: -14px; width: 22px; transform: rotate(0deg); }
.cat-whisker-left-3 { top: 59px; left: -12px; width: 20px; transform: rotate(8deg); }

.cat-whisker-right-1 { top: 45px; right: -12px; width: 20px; transform: rotate(8deg); }
.cat-whisker-right-2 { top: 52px; right: -14px; width: 22px; transform: rotate(0deg); }
.cat-whisker-right-3 { top: 59px; right: -12px; width: 20px; transform: rotate(-8deg); }

/* Body */
.cat-body {
    width: 45px;
    height: 35px;
    background: linear-gradient(180deg, #787878 0%, #606060 100%);
    border-radius: 30% 30% 40% 40%;
    position: absolute;
    top: 70px;
    left: 15px;
    z-index: 1;
}

/* Paws */
.cat-paws {
    position: absolute;
    bottom: -2px;
    left: 18px;
    display: flex;
    gap: 20px;
    z-index: 3;
}

.cat-paw {
    width: 16px;
    height: 12px;
    background: linear-gradient(180deg, #909090, #707070);
    border-radius: 50% 50% 40% 40%;
    position: relative;
}

.cat-paw::after {
    content: '';
    position: absolute;
    top: -2px;
    left: 2px;
    width: 3px;
    height: 3px;
    background: #505050;
    border-radius: 50%;
    box-shadow: 4px 0 0 #505050, 8px 0 0 #505050;
}

/* Tail - long and fluffy */
.cat-tail {
    width: 35px;
    height: 10px;
    background: linear-gradient(90deg, #707070, #909090, #707070);
    position: absolute;
    top: 65px;
    right: -10px;
    border-radius: 10px;
    transform-origin: left center;
    animation: catTail 2s ease-in-out infinite;
    z-index: 0;
}

.cat-tail::before {
    content: '';
    position: absolute;
    right: -12px;
    top: -4px;
    width: 18px;
    height: 18px;
    background: linear-gradient(90deg, #707070, #909090);
    border-radius: 50%;
}

/* Animations */
@keyframes catBounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
}

@keyframes catBlink {
    0%, 45%, 55%, 100% { transform: scaleY(1); }
    50% { transform: scaleY(0.1); }
}

@keyframes catTail {
    0%, 100% { transform: rotate(15deg); }
    50% { transform: rotate(-25deg); }
}

/* Chat open */
.chat-toggle-btn.closed {
    animation: none;
}

.chat-window {
    position: absolute;
    bottom: 80px;
    right: 0;
    width: 400px;
    height: 550px;
    background: #0a0a0a;
    border: 1px solid #2a2a2a;
    border-radius: 16px;
    display: none;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 15px 50px rgba(0,0,0,0.6);
}

.chat-window.active {
    display: flex;
}

.chat-header {
    background: #111111;
    padding: 16px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #222222;
}

.chat-header-info {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #ffffff;
    font-weight: 600;
    font-size: 14px;
}

.chat-header-info i {
    color: #00ff88;
    font-size: 22px;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.chat-close-btn {
    background: none;
    border: none;
    color: #666666;
    cursor: pointer;
    font-size: 18px;
    padding: 5px;
    transition: color 0.3s;
}

.chat-close-btn:hover {
    color: #ffffff;
}

.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 15px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    scrollbar-width: thin;
    scrollbar-color: #333333 #0a0a0a;
}

.chat-messages::-webkit-scrollbar {
    width: 6px;
}

.chat-messages::-webkit-scrollbar-track {
    background: #0a0a0a;
}

.chat-messages::-webkit-scrollbar-thumb {
    background: #333333;
    border-radius: 3px;
}

.chat-message {
    display: flex;
    max-width: 90%;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.chat-message.user {
    align-self: flex-end;
}

.chat-message.bot {
    align-self: flex-start;
}

.chat-message .message-content {
    padding: 12px 16px;
    border-radius: 16px;
    font-size: 14px;
    line-height: 1.5;
}

.chat-message.user .message-content {
    background: #1a1a1a;
    color: #ffffff;
    border: 1px solid #333333;
    border-bottom-right-radius: 4px;
}

.chat-message.bot .message-content {
    background: #111111;
    color: #e0e0e0;
    border: 1px solid #222222;
    border-bottom-left-radius: 4px;
}

.chat-message.bot .message-content a {
    color: #00ff88;
    text-decoration: none;
    font-weight: 500;
}

.chat-message.bot .message-content a:hover {
    text-decoration: underline;
}

.chat-message.bot .message-content ul {
    margin: 8px 0;
    padding-left: 18px;
}

.chat-message.bot .message-content li {
    margin: 4px 0;
    color: #bbbbbb;
    font-size: 13px;
}

.product-card {
    display: block;
    padding: 0;
    background: var(--bg-color, #fff);
    border-radius: 12px;
    overflow: hidden;
    margin: 8px 0;
    transition: all 0.3s;
    cursor: pointer;
}

.product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

.product-card-img {
    position: relative;
    aspect-ratio: 3/4;
    overflow: hidden;
    background: #f0f0f0;
}

.product-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.product-card:hover .product-card-img img {
    transform: scale(1.05);
}

.product-card-badges {
    position: absolute;
    top: 8px;
    left: 8px;
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.product-card-badge {
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
}

.product-card-badge.sale {
    background: #dc3545;
    color: #fff;
}

.product-card-badge.new {
    background: #333;
    color: #fff;
}

.product-card-actions {
    position: absolute;
    top: 8px;
    right: 8px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    opacity: 0;
    transition: opacity 0.3s;
}

.product-card:hover .product-card-actions {
    opacity: 1;
}

.product-card-action {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #fff;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    transition: all 0.3s;
}

.product-card-action:hover {
    background: #333;
    color: #fff;
}

.product-card-info {
    padding: 12px;
    background: #fff;
}

.product-card-name {
    font-weight: 500;
    color: #333;
    font-size: 13px;
    margin-bottom: 6px;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.product-card-name a {
    color: inherit;
    text-decoration: none;
}

.product-card-name a:hover {
    color: var(--accent-color, #404040);
}

.product-card-price {
    display: flex;
    align-items: center;
    gap: 8px;
}

.product-card-current {
    color: #333;
    font-weight: 700;
    font-size: 15px;
}

.product-card-original {
    color: #999;
    font-size: 13px;
    text-decoration: line-through;
}

.chat-quick-actions {
    padding: 10px 12px;
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    border-top: 1px solid #1a1a1a;
    background: #0d0d0d;
}

.chat-quick-actions button {
    background: #151515;
    color: #cccccc;
    border: 1px solid #2a2a2a;
    padding: 6px 10px;
    border-radius: 15px;
    font-size: 11px;
    cursor: pointer;
    transition: all 0.2s;
}

.chat-quick-actions button:hover {
    background: #222222;
    color: #ffffff;
    border-color: #444444;
}

.chat-input-form {
    padding: 12px;
    display: flex;
    gap: 10px;
    border-top: 1px solid #1a1a1a;
    background: #080808;
}

.chat-input-form input {
    flex: 1;
    background: #151515;
    color: #ffffff;
    border: 1px solid #2a2a2a;
    padding: 12px 16px;
    border-radius: 25px;
    font-size: 14px;
    outline: none;
    transition: border-color 0.3s;
}

.chat-input-form input:focus {
    border-color: #444444;
}

.chat-input-form input::placeholder {
    color: #555555;
}

.chat-input-form button {
    background: #00ff88;
    color: #000000;
    border: none;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.chat-input-form button:hover {
    background: #00cc6a;
    transform: scale(1.05);
}

.chat-typing {
    display: flex;
    gap: 4px;
    padding: 15px;
    background: #111111;
    border: 1px solid #222222;
    border-radius: 15px;
    width: fit-content;
    margin-bottom: 10px;
}

.chat-typing span {
    width: 8px;
    height: 8px;
    background: #00ff88;
    border-radius: 50%;
    animation: typing 1.4s infinite;
}

.chat-typing span:nth-child(2) { animation-delay: 0.2s; }
.chat-typing span:nth-child(3) { animation-delay: 0.4s; }

@keyframes typing {
    0%, 100% { opacity: 0.3; transform: scale(1); }
    50% { opacity: 1; transform: scale(1.2); }
}

.complaint-form {
    background: #151515;
    padding: 15px;
    border-radius: 10px;
    margin: 10px 0;
}

.complaint-form input,
.complaint-form textarea {
    width: 100%;
    background: #1a1a1a;
    color: #ffffff;
    border: 1px solid #333333;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 10px;
    font-size: 13px;
}

.complaint-form textarea {
    min-height: 80px;
    resize: none;
}

.complaint-form button {
    background: #00ff88;
    color: #000000;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    width: 100%;
}

@media (max-width: 480px) {
    .chat-widget { bottom: 15px; right: 10px; }
    
    .chat-window {
        width: calc(100vw - 20px);
        height: calc(100vh - 100px);
        right: -5px;
        bottom: 65px;
    }
    
    .chat-toggle-btn { padding: 12px 16px; }
    .chat-toggle-btn span { display: none; }
}
</style>

<script>
const siteUrl = '<?php echo SITE_URL; ?>';
let orderLookupMode = false;
let complaintMode = false;

const knowledgeBase = {
    greetings: ['Hello! How can I help you today? 😊', 'Hi there! What can I assist you with?', 'Hey! I\'m here to help. What do you need?'],
    thanks: ['You\'re welcome! Let me know if you need anything else.', 'Happy to help! Feel free to ask more questions.', 'My pleasure! Anything else I can help with?'],
    search: { keywords: ['search', 'find', 'look for', 'show me', 'looking', 'want to buy', 'need'] },
    newArrivals: { keywords: ['new', 'new arrival', 'latest', 'fresh', 'just arrived', 'new collection'] },
    bestSellers: { keywords: ['best', 'popular', 'top', 'trending', 'most selling', 'bestseller', 'hot'] },
    order: { keywords: ['order', 'track', 'shipment', 'delivery', 'status', 'arrived', 'dispatched', 'shipping'] },
    return: { keywords: ['return', 'exchange', 'refund', 'money back', 'replace', 'change'] },
    shipping: { keywords: ['shipping', 'delivery', 'courier', 'free', 'cost', 'time', 'days'] },
    size: { keywords: ['size', 'fit', 'measurement', 'guide', 'large', 'medium', 'small', 'xl'] },
    contact: { keywords: ['contact', 'phone', 'email', 'support', 'help'] },
    payment: { keywords: ['payment', 'pay', 'cod', 'cash', 'card', 'online', 'bank'] },
    account: { keywords: ['account', 'login', 'register', 'signup', 'password'] },
    complaint: { keywords: ['complaint', 'problem', 'issue', 'wrong', 'damaged', 'bad experience', 'unhappy', 'angry', 'disappointed'] },
    about: { keywords: ['about', 'company', 'who', 'what is'] },
    timing: { keywords: ['timing', 'hours', 'open', 'close', 'working hours'] },
    cod: { keywords: ['cod', 'cash on delivery', 'cash on delivery'] }
};

const responses = {
    newArrivals: `<p>🆕 <strong>Our Latest Collection:</strong></p>
<p style="margin-top:8px;">Check out these new arrivals - fresh styles just added!</p>
<div id="productResults"></div>
<p style="margin-top:10px;font-size:12px;color:#888;">Or tell me what type of product you're looking for!</p>`,
    bestSellers: `<p>🔥 <strong>Best Sellers - Trending Now:</strong></p>
<p style="margin-top:8px;">These products are flying off the shelves!</p>
<div id="productResults"></div>`,
    order: `<p>📦 <strong>Track Your Order:</strong></p>
<p style="margin-top:8px;">To track your order:</p>
<ol style="margin:8px 0;padding-left:18px;color:#ccc;">
<li>Go to <a href="${siteUrl}/track-order.php">Track Order</a></li>
<li>Enter your order number</li>
<li>Get real-time status updates</li>
</ol>
<p style="margin-top:10px;"><strong>Or just share your order number here</strong> and I'll check it for you!</p>`,
    return: `<p>↩️ <strong>Return Policy:</strong></p>
<ul style="margin:8px 0;padding-left:18px;color:#ccc;">
<li>7 days return window</li>
<li>Items must be unused with tags</li>
<li>Easy exchange or full refund</li>
<li>Free return pickup</li>
</ul>
<p style="margin-top:10px;"><a href="${siteUrl}/returns.php">Learn more about returns</a></p>`,
    shipping: `<p>🚚 <strong>Shipping Info:</strong></p>
<ul style="margin:8px 0;padding-left:18px;color:#ccc;">
<li><strong>Free shipping</strong> on orders over Rs 2999</li>
<li>Standard shipping: Rs 199</li>
<li>Lahore: 1-2 business days</li>
<li>Other cities: 3-5 business days</li>
<li>COD available!</li>
</ul>`,
    size: `<p>📏 <strong>Size Guide:</strong></p>
<ul style="margin:8px 0;padding-left:18px;color:#ccc;">
<li>Small (S) - Chest 38-40"</li>
<li>Medium (M) - Chest 40-42"</li>
<li>Large (L) - Chest 42-44"</li>
<li>XL - Chest 44-46"</li>
</ul>
<p style="margin-top:10px;"><a href="${siteUrl}/size-guide.php">View full size guide</a> | Free size exchange!</p>`,
    contact: `<p>📞 <strong>Contact Us:</strong></p>
<ul style="margin:8px 0;padding-left:18px;color:#ccc;">
<li>Email: support@mfstore.com</li>
<li>Phone: +92 42 111 222 333</li>
<li>Available 24/7!</li>
</ul>
<p style="margin-top:10px;">We typically respond within 1 hour!</p>`,
    payment: `<p>💳 <strong>Payment Methods:</strong></p>
<ul style="margin:8px 0;padding-left:18px;color:#ccc;">
<li>Cash on Delivery (COD)</li>
<li>Credit/Debit Cards</li>
<li>EasyPaisa & JazzCash</li>
<li>Bank Transfer</li>
</ul>
<p style="margin-top:10px;">All payments are secure! 🔒</p>`,
    account: `<p>👤 <strong>Account Help:</strong></p>
<ul style="margin:8px 0;padding-left:18px;color:#ccc;">
<li><a href="${siteUrl}/login.php">Login</a> - View order history</li>
<li><a href="${siteUrl}/register.php">Register</a> - Create account</li>
<li><a href="${siteUrl}/forgot-password.php">Forgot Password</a></li>
</ul>`,
    complaint: `<p>😤 <strong>Sorry to hear you had a bad experience!</strong></p>
<p>Please tell me what happened and I'll help you resolve it.</p>
<div class="complaint-form">
    <input type="text" id="complaintOrder" placeholder="Your Order Number (if applicable)">
    <textarea id="complaintText" placeholder="Describe your issue..."></textarea>
    <button onclick="submitComplaint()">Submit Complaint</button>
</div>
<p style="font-size:12px;color:#666;">Our team will contact you within 24 hours!</p>`,
    about: `<p>🏪 <strong>Men's Fashion Store</strong></p>
<p style="margin-top:8px;">Your trusted destination for premium men's fashion. Quality clothing, timeless design, and excellent service since 2020.</p>
<p style="margin-top:10px;"><a href="${siteUrl}/about.php">Learn more about us</a></p>`,
    cod: `<p>💵 <strong>Cash on Delivery:</strong></p>
<p>Yes! We offer COD across Pakistan.</p>
<ul style="margin:8px 0;padding-left:18px;color:#ccc;">
<li>Pay when you receive your order</li>
<li>No advance payment needed</li>
<li>Easy and secure</li>
</ul>`
};

function toggleChat() {
    const window = document.getElementById('chatWindow');
    const btn = document.getElementById('chatBtn');
    window.classList.toggle('active');
    btn.classList.toggle('closed');
    
    // Cat blinks when chat opens
    if(window.classList.contains('active')){
        const eyes = document.querySelectorAll('.cat-eye');
        eyes.forEach(eye => eye.style.animation = 'none');
        setTimeout(() => {
            eyes.forEach(eye => eye.style.animation = '');
        }, 100);
    }
}

// Cat follows mouse
document.addEventListener('mousemove', function(e) {
    const btn = document.getElementById('chatBtn');
    const rect = btn.getBoundingClientRect();
    const centerX = rect.left + rect.width / 2;
    const centerY = rect.top + rect.height / 2;
    const moveX = Math.max(-8, Math.min(8, (e.clientX - centerX) / 20));
    const moveY = Math.max(-8, Math.min(8, (e.clientY - centerY) / 20));
    btn.style.transform = `translate(${moveX}px, ${moveY}px)`;
});

document.addEventListener('mouseleave', function() {
    const btn = document.getElementById('chatBtn');
    btn.style.transform = 'translate(0, 0)';
});

function sendQuickMessage(msg) {
    document.getElementById('chatInput').value = msg;
    sendMessage(event);
}

function sendMessage(event) {
    event.preventDefault();
    const input = document.getElementById('chatInput');
    const msg = input.value.trim();
    if (msg) {
        addMessage(msg, 'user');
        input.value = '';
        processMessage(msg);
    }
}

function addMessage(html, sender) {
    const container = document.getElementById('chatMessages');
    const div = document.createElement('div');
    div.className = `chat-message ${sender}`;
    div.innerHTML = `<div class="message-content">${html}</div>`;
    container.appendChild(div);
    container.scrollTop = container.scrollHeight;
}

function showTyping() {
    const container = document.getElementById('chatMessages');
    const div = document.createElement('div');
    div.className = 'chat-message bot';
    div.id = 'typing';
    div.innerHTML = '<div class="chat-typing"><span></span><span></span><span></span></div>';
    container.appendChild(div);
    container.scrollTop = container.scrollHeight;
}

function hideTyping() {
    const t = document.getElementById('typing');
    if (t) t.remove();
}

function processMessage(message) {
    showTyping();
    message = message.toLowerCase();
    let response = null;
    let matched = false;

    // Check complaint mode
    if (complaintMode) {
        submitComplaintData(message);
        hideTyping();
        return;
    }

    // Greetings
    if (knowledgeBase.search.keywords.some(k => message.includes(k))) {
        if (knowledgeBase.newArrivals.keywords.some(k => message.includes(k))) {
            response = responses.newArrivals;
            matched = true;
            setTimeout(() => loadProducts('new'), 500);
        } else if (knowledgeBase.bestSellers.keywords.some(k => message.includes(k))) {
            response = responses.bestSellers;
            matched = true;
            setTimeout(() => loadProducts('best'), 500);
        } else {
            response = `<p>🔍 <strong>Search Products:</strong></p><p>Tell me what you're looking for! For example:</p><ul><li>"Shirts under 2000"</li><li>"Blue jeans"</li><li>"Formal pants"</li></ul>`;
            matched = true;
        }
    }
    else if (knowledgeBase.newArrivals.keywords.some(k => message.includes(k))) { response = responses.newArrivals; matched = true; setTimeout(() => loadProducts('new'), 500); }
    else if (knowledgeBase.bestSellers.keywords.some(k => message.includes(k))) { response = responses.bestSellers; matched = true; setTimeout(() => loadProducts('best'), 500); }
    else if (message.includes('hi') || message.includes('hello') || message.includes('hey')) { response = knowledgeBase.greetings[Math.floor(Math.random() * 3)]; matched = true; }
    else if (message.includes('thank')) { response = knowledgeBase.thanks[Math.floor(Math.random() * 3)]; matched = true; }
    else if (knowledgeBase.order.keywords.some(k => message.includes(k))) { response = responses.order; matched = true; }
    else if (knowledgeBase.return.keywords.some(k => message.includes(k))) { response = responses.return; matched = true; }
    else if (knowledgeBase.shipping.keywords.some(k => message.includes(k))) { response = responses.shipping; matched = true; }
    else if (knowledgeBase.size.keywords.some(k => message.includes(k))) { response = responses.size; matched = true; }
    else if (knowledgeBase.contact.keywords.some(k => message.includes(k))) { response = responses.contact; matched = true; }
    else if (knowledgeBase.payment.keywords.some(k => message.includes(k))) { response = responses.payment; matched = true; }
    else if (knowledgeBase.account.keywords.some(k => message.includes(k))) { response = responses.account; matched = true; }
    else if (knowledgeBase.about.keywords.some(k => message.includes(k))) { response = responses.about; matched = true; }
    else if (knowledgeBase.cod.keywords.some(k => message.includes(k))) { response = responses.cod; matched = true; }
    else if (knowledgeBase.complaint.keywords.some(k => message.includes(k))) { response = responses.complaint; complaintMode = true; matched = true; }
    else if (message.match(/\d{4,}/)) { response = responses.order; matched = true; }

    setTimeout(() => {
        hideTyping();
        if (!response) {
            response = `<p>🤔 I didn't get that. Try these:</p>
<ul style="margin-top:8px;">
<li>"Show me new arrivals"</li>
<li>"Track my order"</li>
<li>"Return policy"</li>
<li>"Free shipping?"</li>
</ul>
<p style="margin-top:10px;">Or email us at support@mfstore.com</p>`;
        }
        addMessage(response, 'bot');
    }, 600 + Math.random() * 600);
}

async function loadProducts(type) {
    try {
        const res = await fetch(`${siteUrl}/api/products.php?action=${type}&limit=4`);
        const products = await res.json();
        let html = '';
        if (products.length === 0) {
            html = '<p style="color:#888;">No products found</p>';
        } else {
            products.forEach(p => {
                const price = p.sale_price ? p.sale_price : p.price;
                const original = p.sale_price ? `<span class="product-card-original">Rs ${p.price}</span>` : '';
                const badge = p.sale_price ? '<span class="product-card-badge sale">Sale</span>' : '';
                html += `<a href="${siteUrl}/product.php?slug=${p.slug}" class="product-card" style="text-decoration:none;">
                    <div class="product-card-img">
                        <img src="${siteUrl}/assets/images/uploads/${p.image}" alt="${p.name}" onerror="this.src='${siteUrl}/assets/images/uploads/placeholder.svg'">
                        ${badge ? `<div class="product-card-badges">${badge}</div>` : ''}
                    </div>
                    <div class="product-card-info">
                        <div class="product-card-name"><a href="${siteUrl}/product.php?slug=${p.slug}">${p.name}</a></div>
                        <div class="product-card-price">
                            <span class="product-card-current">Rs ${price.toLocaleString()}</span>
                            ${original}
                        </div>
                    </div>
                </a>`;
            });
        }
        document.getElementById('productResults').innerHTML = html;
    } catch(e) {
        document.getElementById('productResults').innerHTML = '<p style="color:#888;">Please refresh and try again</p>';
    }
}

function submitComplaint() {
    const order = document.getElementById('complaintOrder').value;
    const text = document.getElementById('complaintText').value;
    if (!text) {
        addMessage('<p style="color:#ff4444;">Please describe your issue!</p>', 'bot');
        return;
    }
    addMessage('<p>✅ Your complaint has been submitted! Our team will contact you within 24 hours.</p>', 'bot');
    complaintMode = false;
}

function submitComplaintData(msg) {
    hideTyping();
    complaintMode = false;
    addMessage(`<p>Thank you for sharing. Your complaint has been recorded!</p><p>Our team will contact you within 24 hours to resolve this issue.</p>`, 'bot');
}
</script>