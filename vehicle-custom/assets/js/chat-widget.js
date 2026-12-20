/**
 * MotorValidate — Chat Widget
 * Talks to a separately-hosted Node.js assistant (see functions.php,
 * vehicle_enqueue_chat_widget(), which sets window.MOTORVALIDATE_CHAT_API).
 * Closed by default; opens on bubble click, closes on the × inside the
 * panel, the Escape key, or a click outside the panel.
 */
(function () {
  var API_URL = window.MOTORVALIDATE_CHAT_API || '/api/chat';

  var STORAGE_KEY = 'mv_chat_history_v1';
  var MAX_HISTORY = 10;

  var history = loadHistory();
  var open = false;
  var sending = false;

  var root = document.createElement('div');
  root.id = 'mv-chat-root';
  root.innerHTML =
    '<button id="mv-chat-toggle" aria-label="Open chat" aria-expanded="false">' +
    '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>' +
    '</button>' +
    '<div id="mv-chat-panel" hidden>' +
    '  <div id="mv-chat-header">' +
    '    <div>' +
    '      <strong>MotorValidate Assistant</strong>' +
    '      <div id="mv-chat-subtitle">Ask about reports, pricing &amp; coverage</div>' +
    '    </div>' +
    '    <button id="mv-chat-close" aria-label="Close chat">&times;</button>' +
    '  </div>' +
    '  <div id="mv-chat-messages"></div>' +
    '  <form id="mv-chat-form">' +
    '    <input id="mv-chat-input" type="text" autocomplete="off" placeholder="e.g. What does the report include?" maxlength="500" />' +
    '    <button type="submit" id="mv-chat-send" aria-label="Send">' +
    '      <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M2 21l21-9L2 3v7l15 2-15 2z"/></svg>' +
    '    </button>' +
    '  </form>' +
    '</div>';
  document.body.appendChild(root);

  var panel = root.querySelector('#mv-chat-panel');
  var toggleBtn = root.querySelector('#mv-chat-toggle');
  var closeBtn = root.querySelector('#mv-chat-close');
  var messagesEl = root.querySelector('#mv-chat-messages');
  var form = root.querySelector('#mv-chat-form');
  var input = root.querySelector('#mv-chat-input');

  if (history.length === 0) {
    addMessage(
      'assistant',
      "Hi! I'm the MotorValidate assistant. Ask me anything about our vehicle history reports — pricing, what's covered, how long it takes, or how to get started."
    );
  } else {
    history.forEach(function (m) {
      renderMessage(m.role, m.content);
    });
  }

  toggleBtn.addEventListener('click', function () {
    setOpen(!open);
  });
  closeBtn.addEventListener('click', function () {
    setOpen(false);
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && open) setOpen(false);
  });
  document.addEventListener('click', function (e) {
    if (open && !root.contains(e.target)) setOpen(false);
  });

  function setOpen(next) {
    open = next;
    panel.hidden = !open;
    toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    toggleBtn.setAttribute('aria-label', open ? 'Close chat' : 'Open chat');
    if (open) {
      input.focus();
      scrollToBottom();
    }
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var text = input.value.trim();
    if (!text || sending) return;
    input.value = '';
    sendMessage(text);
  });

  function sendMessage(text) {
    addMessage('user', text);
    var typingEl = addMessage('assistant', '…', true);
    sending = true;
    setFormDisabled(true);

    fetch(API_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        message: text,
        history: history.slice(-MAX_HISTORY),
      }),
    })
      .then(function (res) {
        return res.json().then(function (data) {
          return { ok: res.ok, data: data };
        });
      })
      .then(function (result) {
        typingEl.remove();
        if (result.ok && result.data.reply) {
          addMessage('assistant', result.data.reply);
        } else {
          addMessage(
            'assistant',
            result.data.error ||
              'Sorry, something went wrong. Please try again or contact info@motorvalidate.co.uk.'
          );
        }
      })
      .catch(function () {
        typingEl.remove();
        addMessage(
          'assistant',
          "Sorry, I couldn't reach the assistant. Please check your connection and try again."
        );
      })
      .finally(function () {
        sending = false;
        setFormDisabled(false);
        input.focus();
      });
  }

  function setFormDisabled(disabled) {
    input.disabled = disabled;
    form.querySelector('#mv-chat-send').disabled = disabled;
  }

  function addMessage(role, content, ephemeral) {
    var el = renderMessage(role, content);
    if (!ephemeral) {
      history.push({ role: role, content: content });
      history = history.slice(-MAX_HISTORY);
      saveHistory(history);
    }
    return el;
  }

  function renderMessage(role, content) {
    var bubble = document.createElement('div');
    bubble.className = 'mv-msg mv-msg-' + role;
    bubble.textContent = content;
    messagesEl.appendChild(bubble);
    scrollToBottom();
    return bubble;
  }

  function scrollToBottom() {
    messagesEl.scrollTop = messagesEl.scrollHeight;
  }

  function loadHistory() {
    try {
      var raw = sessionStorage.getItem(STORAGE_KEY);
      var parsed = raw ? JSON.parse(raw) : [];
      return Array.isArray(parsed) ? parsed : [];
    } catch (e) {
      return [];
    }
  }

  function saveHistory(h) {
    try {
      sessionStorage.setItem(STORAGE_KEY, JSON.stringify(h));
    } catch (e) {
      /* ignore quota errors */
    }
  }
})();
