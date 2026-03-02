(() => {
    const widget = document.getElementById('aiChatWidget');
    if (!widget) return;

    const toggleBtn = document.getElementById('aiChatToggle');
    const closeBtn = document.getElementById('aiChatClose');
    const panel = document.getElementById('aiChatPanel');
    const messages = document.getElementById('aiChatMessages');
    const form = document.getElementById('aiChatForm');
    const input = document.getElementById('aiChatInput');

    const STORAGE_KEY = 'kmtso_ai_chat_state';
    const MAX_HISTORY = 30;

    const saveState = (state) => {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
        } catch (e) {
            // ignore storage errors
        }
    };

    const loadState = () => {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            return raw ? JSON.parse(raw) : null;
        } catch (e) {
            return null;
        }
    };

    const state = loadState() || { open: false, history: [] };

    const shouldClearOnLoad = () => {
        try {
            if (performance && performance.getEntriesByType) {
                const nav = performance.getEntriesByType('navigation')[0];
                if (nav && nav.type === 'reload') {
                    return true;
                }
            }
            if (performance && performance.navigation) {
                return performance.navigation.type === 1;
            }
        } catch (e) {
            // ignore
        }
        return false;
    };

    if (shouldClearOnLoad()) {
        state.history = [];
        state.open = false;
        saveState(state);
    }

    window.addEventListener('beforeunload', () => {
        try {
            localStorage.removeItem(STORAGE_KEY);
        } catch (e) {
            // ignore
        }
    });

    const setOpen = (open) => {
        widget.classList.toggle('open', open);
        state.open = open;
        saveState(state);
        if (open) {
            setTimeout(() => input?.focus(), 100);
        }
    };

    toggleBtn?.addEventListener('click', () => setOpen(!widget.classList.contains('open')));
    closeBtn?.addEventListener('click', () => setOpen(false));

    const addMessage = (text, type = 'bot') => {
        const item = document.createElement('div');
        item.className = `ai-message ${type}`;
        const bubble = document.createElement('div');
        bubble.className = 'ai-bubble';
        bubble.textContent = text;
        item.appendChild(bubble);
        messages.appendChild(item);
        messages.scrollTop = messages.scrollHeight;
        return item;
    };

    const addSources = (sources) => {
        if (!sources?.length) return;
        const wrap = document.createElement('div');
        wrap.className = 'ai-sources';
        const title = document.createElement('div');
        title.className = 'ai-sources-title';
        title.textContent = 'Kaynaklar';
        wrap.appendChild(title);
        sources.slice(0, 3).forEach((src) => {
            const link = document.createElement('a');
            link.href = src.url || '#';
            link.target = '_blank';
            link.rel = 'noopener';
            link.textContent = src.title || src.url;
            wrap.appendChild(link);
        });
        messages.appendChild(wrap);
        messages.scrollTop = messages.scrollHeight;
    };

    const addSourceLink = (url) => {
        if (!url) return;
        const wrap = document.createElement('div');
        wrap.className = 'ai-source-link';
        const link = document.createElement('a');
        link.href = url;
        link.target = '_blank';
        link.rel = 'noopener';
        link.textContent = 'İlgili sayfaya git';
        wrap.appendChild(link);
        messages.appendChild(wrap);
        messages.scrollTop = messages.scrollHeight;
    };

    const addSuggestions = (suggestions) => {
        if (!suggestions?.length) return;
        const wrap = document.createElement('div');
        wrap.className = 'ai-suggestions';
        const title = document.createElement('div');
        title.className = 'ai-suggestions-title';
        title.textContent = 'Bunu mu sormak istediniz?';
        wrap.appendChild(title);
        suggestions.slice(0, 3).forEach((item) => {
            const text = typeof item === 'string' ? item : (item?.label || '');
            const url = typeof item === 'object' ? item?.url : '';
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = text;
            btn.addEventListener('click', () => {
                if (url) {
                    window.location.href = url;
                    return;
                }
                sendMessage(text);
            });
            wrap.appendChild(btn);
        });
        messages.appendChild(wrap);
        messages.scrollTop = messages.scrollHeight;
    };

    const renderHistory = () => {
        messages.innerHTML = '';
        if (!state.history.length) {
            state.history = [{
                type: 'bot',
                text: 'Merhaba! KMTSO içeriklerinden sorularını yanıtlayabilirim. Nasıl yardımcı olayım?'
            }];
        }
        state.history.forEach((entry) => {
            addMessage(entry.text, entry.type);
            if (entry.type === 'bot') {
                if (entry.suggestions?.length) {
                    addSuggestions(entry.suggestions);
                }
                if (entry.source_url) {
                    addSourceLink(entry.source_url);
                }
            }
        });
        messages.scrollTop = messages.scrollHeight;
    };

    const pushHistory = (entry) => {
        state.history.push(entry);
        if (state.history.length > MAX_HISTORY) {
            state.history = state.history.slice(-MAX_HISTORY);
        }
        saveState(state);
    };

    const showTyping = () => {
        const item = document.createElement('div');
        item.className = 'ai-message bot';
        const bubble = document.createElement('div');
        bubble.className = 'ai-bubble typing';
        bubble.innerHTML = '<span></span><span></span><span></span>';
        item.appendChild(bubble);
        messages.appendChild(item);
        messages.scrollTop = messages.scrollHeight;
        return item;
    };

    const sendMessage = async (text) => {
        addMessage(text, 'user');
        pushHistory({ type: 'user', text });
        const typing = showTyping();
        try {
            const res = await fetch('api/ai-chat.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: text })
            });
            const data = await res.json();
            typing.remove();
            if (data.ok) {
                const answer = data.answer || 'Yanıt alınamadı.';
                const followUps = (data.follow_ups && data.follow_ups.length) ? data.follow_ups : (data.suggestions || []);
                addMessage(answer, 'bot');
                addSuggestions(followUps);
                addSourceLink(data.source_url || '');
                pushHistory({
                    type: 'bot',
                    text: answer,
                    suggestions: followUps,
                    source_url: data.source_url || ''
                });
            } else {
                const errorText = data.error || 'Bir hata oluştu.';
                addMessage(errorText, 'bot');
                pushHistory({ type: 'bot', text: errorText });
            }
        } catch (err) {
            typing.remove();
            const fallbackText = 'Yanıt alınamadı. Lütfen tekrar deneyin.';
            addMessage(fallbackText, 'bot');
            pushHistory({ type: 'bot', text: fallbackText });
        }
    };

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) return;
        input.value = '';
        sendMessage(text);
    });

    renderHistory();
    if (state.open) {
        setOpen(true);
    }
})();

