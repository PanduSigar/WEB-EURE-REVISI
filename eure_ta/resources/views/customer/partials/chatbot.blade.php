<!-- EURE CARE CHATBOT WIDGET -->
<button
    id="chatFab"
    type="button"
    class="chat-fab"
    aria-label="Buka EURE Care"
    aria-expanded="false"
    aria-controls="chatPanel"
>
    <svg class="chat-icon-bubble" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
    </svg>
    <svg class="chat-icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M18 6 6 18M6 6l12 12"/>
    </svg>
</button>

<section id="chatPanel" class="chat-panel" role="dialog" aria-labelledby="chatHeadTitle" aria-hidden="true">
    <div class="chat-head">
        <div>
            <div id="chatHeadTitle" class="chat-head-title">EURE Care</div>
            <div class="chat-head-sub">Asisten FAQ Pelanggan</div>
        </div>
        <button id="chatCloseBtn" type="button" aria-label="Tutup asisten EURE" style="font-size:22px;color:#ffffff;line-height:1;">&times;</button>
    </div>

    <div id="chatMessages" class="chat-messages" aria-live="polite">
        <div class="msg msg-bot">Halo, selamat datang di EURE. Pilih topik di bawah atau ketik pertanyaan singkat Anda mengenai pesanan, retur, refund, atau metode pembayaran.</div>
    </div>

    <div class="chat-topics" aria-label="Topik bantuan cepat">
        <button type="button" class="topic-chip" data-faq="cancel">Pembatalan Pesanan</button>
        <button type="button" class="topic-chip" data-faq="return">Syarat Retur</button>
        <button type="button" class="topic-chip" data-faq="refund">Proses Refund</button>
        <button type="button" class="topic-chip" data-faq="cs">Kontak CS</button>
        <button type="button" class="topic-chip" data-faq="payment">Metode Pembayaran</button>
    </div>

    <form id="chatForm" class="chat-form">
        <label for="chatInput" class="sr-only">Tulis pertanyaan</label>
        <input id="chatInput" type="text" placeholder="Ketik pertanyaan Anda..." autocomplete="off">
        <button type="submit">Kirim</button>
    </form>
</section>

<script>
    (() => {
        const fab = document.getElementById('chatFab');
        const panel = document.getElementById('chatPanel');
        const closeBtn = document.getElementById('chatCloseBtn');
        const messages = document.getElementById('chatMessages');
        const form = document.getElementById('chatForm');
        const input = document.getElementById('chatInput');
        if (!fab || !panel || !messages) return;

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
                text: 'EURE menerima pembayaran melalui:\n- QRIS (mendukung seluruh mobile banking & e-wallet berlogo QRIS)\n- BCA (Transfer Bank / Virtual Account melalui myBCA, BCA mobile, KlikBCA, atau ATM BCA).'
            }
        };

        const appendMsg = (text, isUser) => {
            const div = document.createElement('div');
            div.className = 'msg ' + (isUser ? 'msg-user' : 'msg-bot');
            div.textContent = text;
            messages.appendChild(div);
            messages.scrollTop = messages.scrollHeight;
        };

        const setOpen = (open) => {
            panel.classList.toggle('open', open);
            fab.classList.toggle('is-open', open);
            fab.setAttribute('aria-expanded', open ? 'true' : 'false');
            panel.setAttribute('aria-hidden', open ? 'false' : 'true');
            if (open) {
                window.setTimeout(() => input?.focus(), 60);
            }
        };

        fab.addEventListener('click', () => setOpen(!panel.classList.contains('open')));
        closeBtn?.addEventListener('click', () => setOpen(false));

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && panel.classList.contains('open')) {
                setOpen(false);
                fab.focus();
            }
        });

        panel.querySelectorAll('[data-faq]').forEach((chip) => {
            chip.addEventListener('click', () => {
                const entry = FAQ_DATA[chip.getAttribute('data-faq')];
                if (!entry) return;
                appendMsg(entry.label, true);
                appendMsg(entry.text, false);
            });
        });

        form?.addEventListener('submit', (e) => {
            e.preventDefault();
            const text = (input?.value || '').trim();
            if (!text) return;
            appendMsg(text, true);
            input.value = '';

            const q = text.toLowerCase();
            let reply = 'Untuk pertanyaan ini, silakan pilih salah satu topik di atas atau hubungi Customer Service kami di WhatsApp +62 812-3456-7890.';
            if (q.includes('batal') || q.includes('cancel')) {
                reply = FAQ_DATA.cancel.text;
            } else if (q.includes('retur') || q.includes('kembali') || q.includes('tukar') || q.includes('cacat')) {
                reply = FAQ_DATA.return.text;
            } else if (q.includes('refund') || q.includes('dana')) {
                reply = FAQ_DATA.refund.text;
            } else if (q.includes('cs') || q.includes('wa') || q.includes('whatsapp') || q.includes('kontak') || q.includes('hubungi')) {
                reply = FAQ_DATA.cs.text;
            } else if (q.includes('bayar') || q.includes('qris') || q.includes('bca') || q.includes('transfer')) {
                reply = FAQ_DATA.payment.text;
            } else if (q.includes('ongkir') || q.includes('kirim') || q.includes('kurir')) {
                reply = 'Gratis ongkir seluruh Indonesia untuk min. belanja Rp 300.000. Pilihan kurir (J&T Express & Kurir Lokal Lombok) tampil saat checkout.';
            }
            appendMsg(reply, false);
        });
    })();
</script>
