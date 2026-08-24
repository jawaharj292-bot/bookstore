<!-- ================= CHATBOT START ================= -->

<style>
#chatToggle {
    position: fixed;
    bottom: 20px;
    left: 20px;
    background: black;
    color: white;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    transition: 0.2s;
    z-index: 99999;
}

#chatToggle:hover {
    transform: scale(1.1);
}

#chatBox {
    position: fixed;
    bottom: 90px;
    left: 20px;
    width: 350px;
    height: 450px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    display: flex;
    flex-direction: column;
    overflow: hidden;

    opacity: 0;
    transform: translateX(-30px) scale(0.95);
    pointer-events: none;
    transition: all 0.3s ease-in-out;
    z-index: 99999;
}

#chatBox.active {
    opacity: 1;
    transform: translateX(0) scale(1);
    pointer-events: auto;
}

#chatHeader {
    background: black;
    color: white;
    padding: 10px;
    display: flex;
    justify-content: space-between;
    font-weight: bold;
}

#chatMessages {
    flex: 1;
    padding: 10px;
    overflow-y: auto;
    background: #f5f5f5;
}

.user-msg span {
    background: black;
    color: white;
    padding: 6px 12px;
    border-radius: 15px;
    display: inline-block;
}

.bot-msg span {
    background: #e0e0e0;
    padding: 6px 12px;
    border-radius: 15px;
    display: inline-block;
}

.user-msg {
    text-align: right;
    margin-bottom: 8px;
}

.bot-msg {
    text-align: left;
    margin-bottom: 8px;
}

#chatForm {
    display: flex;
    border-top: 1px solid #ddd;
}

#chatForm input {
    flex: 1;
    border: none;
    padding: 10px;
    outline: none;
}

#chatForm button {
    background: black;
    color: white;
    border: none;
    padding: 10px 15px;
}

.chat-book-card {
    display: flex;
    gap: 10px;
    background: white;
    padding: 8px;
    border-radius: 8px;
    align-items: center;
}

.chat-cart-btn {
    margin-top: 5px;
    background: black;
    color: white;
    border: none;
    padding: 5px 8px;
    border-radius: 5px;
    font-size: 12px;
    cursor: pointer;
}

.dots::after {
    content: '';
    animation: dots 1.5s steps(3, end) infinite;
}

@keyframes dots {
    0% { content: ''; }
    33% { content: '.'; }
    66% { content: '..'; }
    100% { content: '...'; }
}
</style>

<div id="chatToggle">💬</div>

<div id="chatBox">
    <div id="chatHeader">
        Book AI
        <span id="closeChat" style="cursor:pointer;">✖</span>
    </div>

    <div id="chatMessages"></div>

    <form id="chatForm">
        <input type="text" id="userMessage" placeholder="Ask for books..." required>
        <button type="submit">Send</button>
    </form>
</div>

<script>
const chatToggle = document.getElementById("chatToggle");
const chatBox = document.getElementById("chatBox");
const closeChat = document.getElementById("closeChat");
const chatForm = document.getElementById("chatForm");
const chatMessages = document.getElementById("chatMessages");

chatToggle.onclick = () => chatBox.classList.add("active");
closeChat.onclick = () => chatBox.classList.remove("active");

chatForm.addEventListener("submit", function(e){
    e.preventDefault();

    let message = document.getElementById("userMessage").value;

    chatMessages.innerHTML += 
        `<div class="user-msg"><span>${message}</span></div>`;

    let typingDiv = document.createElement("div");
    typingDiv.classList.add("bot-msg");
    typingDiv.id = "typing";
    typingDiv.innerHTML = `<span>Typing<span class="dots"></span></span>`;
    chatMessages.appendChild(typingDiv);

    fetch("chat-response.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "message=" + message
    })
    .then(response => response.text())
    .then(data => {

        let typing = document.getElementById("typing");
        if (typing) typing.remove();

        chatMessages.innerHTML += 
            `<div class="bot-msg"><span>${data}</span></div>`;

        chatMessages.scrollTop = chatMessages.scrollHeight;
    });

    document.getElementById("userMessage").value = "";
});

function addToCart(bookId) {
    fetch("add-to-cart.php?id=" + bookId)
    .then(response => response.text())
    .then(data => {

        let msg = "";

        if (data === "added") {
            msg = "✅ Book added to cart!";
        } else if (data === "exists") {
            msg = "⚠ Already in cart!";
        } else {
            msg = "❌ Error!";
        }

        chatMessages.innerHTML += 
            `<div class="bot-msg"><span>${msg}</span></div>`;

        chatMessages.scrollTop = chatMessages.scrollHeight;
    });
}
</script>

<!-- ================= CHATBOT END ================= -->