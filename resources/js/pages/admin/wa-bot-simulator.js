/**
 * Skrip halaman: /admin/wa-bot-simulator
 * (dipindah dari <script> inline di resources/views/admin/wa-bot-simulator.blade.php)
 */

document.addEventListener('DOMContentLoaded', async () => {
  if (!ui.initDashboard()) return;

  const selectUmkm = document.getElementById('selectUmkm');
  const inputNomor = document.getElementById('inputNomorWa');
  const chatArea = document.getElementById('chatArea');
  const inputPesan = document.getElementById('inputPesanText');
  const fileInput = document.getElementById('fileFotoInput');
  const btnKirim = document.getElementById('btnKirimPesan');
  const stepBadge = document.getElementById('badgeSessionStep');

  // Load UMKMs
  try {
    const res = await api.get('/admin/umkm');
    const list = res.data || [];
    if (list.length > 0) {
      selectUmkm.innerHTML = '<option value="">-- Pilih UMKM untuk Simulasi --</option>' + 
        list.map(u => `<option value="${u.kontak_wa || '081234567890'}">${u.nama_usaha} (${u.kontak_wa || 'No WA'})</option>`).join('');

      selectUmkm.selectedIndex = 1;
      inputNomor.value = selectUmkm.value;
    } else {
      selectUmkm.innerHTML = '<option value="081234567890">UMKM Binaan (081234567890)</option>';
      inputNomor.value = '081234567890';
    }
  } catch (err) {
    selectUmkm.innerHTML = '<option value="081234567890">UMKM Binaan (081234567890)</option>';
    inputNomor.value = '081234567890';
  }

  selectUmkm.addEventListener('change', () => {
    if (selectUmkm.value) {
      inputNomor.value = selectUmkm.value;
    }
  });

  function appendBubble(sender, text, imageSrc = null) {
    const bubble = document.createElement('div');
    bubble.className = `chat-bubble ${sender}`;
    const timeNow = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

    let imgHtml = '';
    if (imageSrc) {
      imgHtml = `<img src="${imageSrc}" class="chat-image-preview d-block" alt="Foto Produk">`;
    }

    bubble.innerHTML = `${imgHtml}<div>${text}</div><div class="chat-time">${timeNow}</div>`;
    chatArea.appendChild(bubble);
    chatArea.scrollTop = chatArea.scrollHeight;
    return bubble;
  }

  function showTypingIndicator() {
    const bubble = document.createElement('div');
    bubble.className = 'chat-bubble bot typing-indicator-bubble';
    bubble.id = 'botTypingBubble';
    bubble.innerHTML = '<div class="typing-dots"><span></span><span></span><span></span></div>';
    chatArea.appendChild(bubble);
    chatArea.scrollTop = chatArea.scrollHeight;
  }

  function hideTypingIndicator() {
    const typing = document.getElementById('botTypingBubble');
    if (typing) {
      typing.remove();
    }
  }

  async function sendWebhookPayload(formData) {
    showTypingIndicator();
    btnKirim.disabled = true;

    try {
      const endpointUrl = `${api.baseUrl || '/api'}/wablas/webhook`;
      const response = await fetch(endpointUrl, {
        method: 'POST',
        body: formData,
        headers: {
          'Accept': 'application/json',
        }
      });

      const data = await response.json();
      hideTypingIndicator();

      if (data.session_step) {
        stepBadge.innerText = data.session_step;
      }

      if (data.reply) {
        appendBubble('bot', data.reply);
      } else if (data.message) {
        appendBubble('bot', data.message);
      }
    } catch (err) {
      hideTypingIndicator();
      console.error('Webhook request error:', err);
      appendBubble('bot', '⚠️ Gagal terhubung ke webhook endpoint backend: ' + err.message);
    } finally {
      btnKirim.disabled = false;
    }
  }

  // Handle Kirim Pesan Teks
  btnKirim.addEventListener('click', async () => {
    const text = inputPesan.value.trim();
    const nomor = inputNomor.value.trim();
    if (!text || !nomor) {
      ui.toast('Pilih UMKM atau isi nomor pengirim terlebih dahulu.', 'warning');
      return;
    }

    appendBubble('user', text);
    inputPesan.value = '';

    const fd = new FormData();
    fd.append('phone', nomor);
    fd.append('message', text);

    await sendWebhookPayload(fd);
  });

  inputPesan.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
      btnKirim.click();
    }
  });

  // Handle Kirim Foto dari File Input
  fileInput.addEventListener('change', async () => {
    if (!fileInput.files.length) return;
    const file = fileInput.files[0];
    const nomor = inputNomor.value.trim();
    if (!nomor) {
      ui.toast('Masukkan nomor WA pengirim terlebih dahulu.', 'warning');
      return;
    }

    const reader = new FileReader();
    reader.onload = async (e) => {
      appendBubble('user', '📷 [Mengirim Foto Produk]', e.target.result);

      const fd = new FormData();
      fd.append('phone', nomor);
      fd.append('file', file);
      fd.append('type', 'image');

      await sendWebhookPayload(fd);
    };
    reader.readAsDataURL(file);
    fileInput.value = '';
  });

  // Handle Kirim Foto dari URL Contoh
  window.kirimContohFoto = async (url) => {
    const nomor = inputNomor.value.trim();
    if (!nomor) {
      ui.toast('Pilih UMKM pengirim terlebih dahulu.', 'warning');
      return;
    }

    appendBubble('user', '📷 [Mengirim Foto Produk]', url);

    const fd = new FormData();
    fd.append('phone', nomor);
    fd.append('url', url);
    fd.append('type', 'image');

    await sendWebhookPayload(fd);
  };

  document.getElementById('btnResetChat').addEventListener('click', async () => {
    const nomor = inputNomor.value.trim();
    if (nomor) {
      const fd = new FormData();
      fd.append('phone', nomor);
      fd.append('message', 'BATAL');
      await fetch(`${api.baseUrl || '/api'}/wablas/webhook`, {
        method: 'POST',
        body: fd,
        headers: { 'Accept': 'application/json' }
      }).catch(() => {});
    }

    chatArea.innerHTML = `
      <div class="chat-bubble bot">
        Sesi simulasi di-reset. Kirim foto produk untuk memulai alur pendaftaran produk baru via WhatsApp Bot.
        <div class="chat-time">Bot System</div>
      </div>
    `;
    stepBadge.innerText = 'idle';
  });

  window.isiContoh = (text) => {
    inputPesan.value = text;
    inputPesan.focus();
  };
});
