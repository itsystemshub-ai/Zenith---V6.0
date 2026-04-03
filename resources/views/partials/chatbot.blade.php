<div id="ai-chatbot-widget" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; font-family: 'Segoe UI', sans-serif;">
    <!-- Chat Toggle Button -->
    <button id="chatbot-toggle" style="width: 60px; height: 60px; border-radius: 50%; background: #1d9e4a; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.15); cursor: pointer; display: flex; align-items: center; justify-content: center; transition: transform 0.3s;">
        <i class="fa fa-comments" style="font-size: 28px; color: white;"></i>
    </button>

    <!-- Chat Window -->
    <div id="chatbot-window" style="display: none; position: absolute; bottom: 80px; right: 0; width: 350px; height: 450px; background: white; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.2); overflow: hidden; flex-direction: column;">
        
        <!-- Header -->
        <div style="background: #1d9e4a; padding: 15px; color: white; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center;">
                <div style="width: 35px; height: 35px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 10px;">
                    <i class="fa fa-robot"></i>
                </div>
                <div>
                    <h5 style="margin: 0; font-size: 16px; font-weight: 600;">Asistente RYTDV</h5>
                    <span style="font-size: 12px; opacity: 0.9;">En línea</span>
                </div>
            </div>
            <button id="chatbot-close" style="background: none; border: none; color: white; cursor: pointer;">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <!-- Messages Area -->
        <div id="chatbot-messages" style="flex: 1; padding: 15px; overflow-y: auto; background: #f9f9f9;">
            <!-- Welcome Message -->
            <div class="message bot" style="margin-bottom: 15px; display: flex; justify-content: flex-start;">
                <div style="background: white; padding: 10px 15px; border-radius: 15px 15px 15px 0; max-width: 80%; box-shadow: 0 1px 2px rgba(0,0,0,0.05); border: 1px solid #eee;">
                    <p style="margin: 0; font-size: 14px; color: #333;">Hola, soy tu asistente virtual. ¿Qué repuesto buscas hoy? (Ej: "Radiador Toyota")</p>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div style="padding: 15px; background: white; border-top: 1px solid #eee; display: flex;">
            <input type="text" id="chatbot-input" placeholder="Escribe aquí..." style="flex: 1; border: 1px solid #ddd; border-radius: 20px; padding: 8px 15px; font-size: 14px; outline: none;">
            <button id="chatbot-send" style="background: #1d9e4a; color: white; border: none; width: 35px; height: 35px; border-radius: 50%; margin-left: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                <i class="fa fa-paper-plane" style="font-size: 14px;"></i>
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('chatbot-toggle');
    const window = document.getElementById('chatbot-window');
    const close = document.getElementById('chatbot-close');
    const input = document.getElementById('chatbot-input');
    const send = document.getElementById('chatbot-send');
    const messages = document.getElementById('chatbot-messages');

    // Toggle Chat
    toggle.addEventListener('click', () => {
        const isVisible = window.style.display === 'flex';
        window.style.display = isVisible ? 'none' : 'flex';
    });

    close.addEventListener('click', () => {
        window.style.display = 'none';
    });

    // Send Message
    function sendMessage() {
        const text = input.value.trim();
        if (!text) return;

        // User Message
        appendMessage(text, 'user');
        input.value = '';

        // Simulate "Thinking"
        const loadingId = appendLoading();

        // AJAX Request
        fetch('{{ route("chat.search") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: text })
        })
        .then(response => response.json())
        .then(data => {
            removeLoading(loadingId);
            if (data.count > 0) {
                appendMessage(`Encontré ${data.count} coincidencias:`, 'bot');
                data.results.forEach(product => {
                    appendProduct(product);
                });
            } else {
                appendMessage('Lo siento, no encontré productos exactos para esa búsqueda. Intenta con otra marca o modelo.', 'bot');
            }
        })
        .catch(error => {
            removeLoading(loadingId);
            appendMessage('Tuve un problema buscando eso. Intenta de nuevo.', 'bot');
        });
    }

    send.addEventListener('click', sendMessage);
    input.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
    });

    function appendMessage(text, type) {
        const div = document.createElement('div');
        div.style.marginBottom = '15px';
        div.style.display = 'flex';
        div.style.justifyContent = type === 'user' ? 'flex-end' : 'flex-start';

        const bubble = document.createElement('div');
        bubble.style.padding = '10px 15px';
        bubble.style.maxWidth = '80%';
        bubble.style.fontSize = '14px';
        
        if (type === 'user') {
            bubble.style.background = '#1d9e4a';
            bubble.style.color = 'white';
            bubble.style.borderRadius = '15px 15px 0 15px';
        } else {
            bubble.style.background = 'white';
            bubble.style.color = '#333';
            bubble.style.borderRadius = '15px 15px 15px 0';
            bubble.style.boxShadow = '0 1px 2px rgba(0,0,0,0.05)';
            bubble.style.border = '1px solid #eee';
        }

        bubble.textContent = text;
        div.appendChild(bubble);
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    }

    function appendProduct(product) {
        const div = document.createElement('div');
        div.style.marginBottom = '10px';
        div.style.padding = '10px';
        div.style.background = 'white';
        div.style.border = '1px solid #eee';
        div.style.borderRadius = '8px';
        div.style.display = 'flex';
        div.style.alignItems = 'center';
        div.style.cursor = 'pointer';
        div.onclick = () => window.location.href = '#'; // Link to product

        const img = document.createElement('img');
        img.src = '{{ url("/") }}/' + product.image;
        img.style.width = '50px';
        img.style.height = '50px';
        img.style.objectFit = 'cover';
        img.style.borderRadius = '4px';
        img.style.marginRight = '10px';

        const info = document.createElement('div');
        info.innerHTML = `<div style="font-weight: 600; font-size: 13px; color: #333;">${product.name}</div><div style="font-size: 12px; color: #777;">${product.sku}</div>`;

        div.appendChild(img);
        div.appendChild(info);
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    }

    function appendLoading() {
        const id = 'loading-' + Date.now();
        const div = document.createElement('div');
        div.id = id;
        div.style.marginBottom = '15px';
        div.style.display = 'flex';
        div.style.justifyContent = 'flex-start';
        div.innerHTML = '<div style="background: white; padding: 10px 15px; border-radius: 15px 15px 15px 0; border: 1px solid #eee;"><i class="fa fa-circle-o-notch fa-spin"></i> Buscando...</div>';
        messages.appendChild(div);
        return id;
    }

    function removeLoading(id) {
        const el = document.getElementById(id);
        if (el) el.remove();
    }
});
</script>
