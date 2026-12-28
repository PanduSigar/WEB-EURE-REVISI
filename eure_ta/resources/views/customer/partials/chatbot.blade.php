<!-- CHATBOT FAQ WIDGET (Exact 1:1 from index (10).html) -->
<button id="chatFab" type="button" class="chat-fab" onclick="toggleChat()" aria-label="Buka Bantuan" aria-expanded="false" title="Bantuan">
    <svg class="chat-icon-bubble" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M6 4.75h12A2.75 2.75 0 0 1 20.75 7.5v6.25A2.75 2.75 0 0 1 18 16.5H9.1L5.2 19.45a.55.55 0 0 1-.88-.44V16.4A2.75 2.75 0 0 1 3.25 13.75V7.5A2.75 2.75 0 0 1 6 4.75Z"/>
        <path d="M8.1 9.2h7.8"/>
        <path d="M8.1 12.35h4.8"/>
    </svg>
    <svg class="chat-icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M7 7l10 10M17 7 7 17"/>
    </svg>
</button>

<section id="chatPanel" class="chat-panel" aria-label="EURE Care">
    <div class="chat-head">
        <div>
            <div class="chat-head-title">EURE Care</div>
            <div class="chat-head-sub">Informasi pesanan &amp; layanan</div>
        </div>
        <button type="button" onclick="toggleChat()" style="color:#fff;font-size:20px;line-height:1;" aria-label="Tutup">&times;</button>
    </div>

    <div id="chatMessages" class="chat-messages" aria-live="polite">
        <div class="msg msg-bot">
            Halo, ada yang bisa kami bantu? Silakan pilih topik di bawah atau ketik pertanyaan Anda.
        </div>
    </div>

    <div class="chat-topics">
        <button type="button" class="topic-chip" onclick="askFaq('cancel')">Pembatalan Pesanan</button>
        <button type="button" class="topic-chip" onclick="askFaq('return')">Syarat Retur</button>
        <button type="button" class="topic-chip" onclick="askFaq('refund')">Proses Refund</button>
        <button type="button" class="topic-chip" onclick="askFaq('cs')">Kontak CS</button>
        <button type="button" class="topic-chip" onclick="askFaq('payment')">Metode Pembayaran</button>
    </div>

    <form class="chat-form" onsubmit="sendChat(event)">
        <label for="chatInput" class="sr-only">Ketik pertanyaan</label>
        <input id="chatInput" type="text" placeholder="Ketik pertanyaan..." autocomplete="off">
        <button type="submit">Kirim</button>
    </form>
</section>

<script>
    (() => {
        const FAQ_DATA = {
            cancel: {
                label: 'Pembatalan Pesanan',
                text: 'Pesanan dapat dibatalkan sebelum masuk proses pengemasan atau nomor resi dibuat (maksimal 2 jam setelah pembayaran terverifikasi). Setelah paket diserahkan ke ekspedisi, pesanan tidak dapat dibatalkan namun tetap bisa diajukan retur apabila memenuhi syarat.'
            },
            return: {
                label: 'Syarat Pengembalian Produk (Retur)',
                text: 'Pengajuan retur diterima maksimal 3x24 jam sejak paket tiba, khusus untuk produk cacat produksi, salah kirim model, atau salah warna. Wajib melampirkan video unboxing utuh tanpa jeda, hijab belum dipakai/dicuci, serta hangtag masih terpasang.'
            },
            refund: {
                label: 'Proses Pengembalian Dana (Refund)',
                text: 'Setelah produk retur kami terima dan lolos pengecekan (1-2 hari kerja), pengembalian dana diproses ke rekening BCA atau saldo asal QRIS dalam 2-5 hari kerja. Biaya pengiriman ditanggung penuh oleh kami apabila kesalahan berasal dari pihak EURE.'
            },
            cs: {
                label: 'Kontak Customer Service',
                text: 'WhatsApp: +62 812-3456-7890\nEmail: hello@eure.co.id\nInstagram DM: @eure.official\nJam operasional: Senin-Sabtu, 09.00-17.00 WITA.'
            },
            payment: {
                label: 'Metode Pembayaran',
                text: 'EURE menerima pembayaran melalui:\n• QRIS (mendukung seluruh mobile banking & e-wallet berlogo QRIS)\n• BCA (Transfer Bank / Virtual Account melalui myBCA, BCA mobile, KlikBCA, atau ATM BCA).'
            }
        };

        const appendMsg = (text, who) => {
            const box = document.getElementById('chatMessages');
            if (!box) return;
            const div = document.createElement('div');
            div.className = `msg ${who === 'user' ? 'msg-user' : 'msg-bot'}`;
            div.textContent = text;
            box.appendChild(div);
            box.scrollTop = box.scrollHeight;
        };

        window.toggleChat = () => {
            const panel = document.getElementById('chatPanel');
            const fab = document.getElementById('chatFab');
            if (!panel || !fab) return;
            const isOpen = panel.classList.toggle('open');
            fab.classList.toggle('is-open', isOpen);
            fab.setAttribute('aria-expanded', String(isOpen));
            fab.setAttribute('aria-label', isOpen ? 'Tutup Bantuan' : 'Buka Bantuan');
        };

        window.askFaq = (key) => {
            const item = FAQ_DATA[key];
            if (!item) return;
            appendMsg(item.label, 'user');
            setTimeout(() => appendMsg(item.text, 'bot'), 180);
        };

        window.sendChat = (e) => {
            e.preventDefault();
            const input = document.getElementById('chatInput');
            const q = (input?.value || '').trim();
            if (!q) return;
            input.value = '';
            appendMsg(q, 'user');

            const low = q.toLowerCase();
            let reply = 'Maaf, saya belum menangkap maksud pertanyaan tersebut. Anda bisa memilih salah satu topik di bawah: Pembatalan Pesanan, Syarat Retur, Proses Refund, Kontak CS, atau Metode Pembayaran.';
            if (/batal|cancel/.test(low)) reply = FAQ_DATA.cancel.text;
            else if (/retur|kembali barang|tukar|cacat|unboxing/.test(low)) reply = FAQ_DATA.return.text;
            else if (/refund|dana|uang kembali/.test(low)) reply = FAQ_DATA.refund.text;
            else if (/kontak|cs|customer|admin|wa|whatsapp|email|hubungi/.test(low)) reply = FAQ_DATA.cs.text;
            else if (/bayar|payment|qris|bca|transfer|rekening|va/.test(low)) reply = FAQ_DATA.payment.text;

            setTimeout(() => appendMsg(reply, 'bot'), 220);
        };

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const panel = document.getElementById('chatPanel');
                if (panel?.classList.contains('open')) toggleChat();
            }
        });
    })();
</script>
