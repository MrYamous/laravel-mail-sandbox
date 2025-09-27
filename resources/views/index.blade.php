<div style="display:flex; height:100vh; font-family:sans-serif;">

    <div style="width:30%; border-right:1px solid #ddd; overflow-y:auto; padding:10px;">
        @forelse($mails as $mail)
            <div class="mail-item" data-id="{{ $mail->id }}"
                 style="padding:8px; border-bottom:1px solid #eee; cursor:pointer;">
                <strong>{{ $mail->subject }}</strong><br>
                <small>{{ $mail->from }} → {{ implode(', ', $mail->to ?? []) }}</small><br>
                <small>{{ $mail->sent_at?->format('Y-m-d H:i') }}</small>
            </div>
        @empty
            <p>No mail found.</p>
        @endforelse

        <div style="margin-top:10px;">{{ $mails->links() }}</div>
    </div>

    <div style="flex:1; padding:10px; overflow-y:auto;" id="mail-detail">
        <p style="color:#888; font-style:italic;">Select a mail to see content.</p>
    </div>

</div>

<script>
document.querySelectorAll('.mail-item').forEach(el => {
    el.addEventListener('click', () => {
        const id = el.dataset.id;

        fetch(`/sandbox-mails/${id}/json`)
            .then(res => res.json())
            .then(mail => {
                const detail = document.getElementById('mail-detail');
                detail.innerHTML = `
                    <h3>${mail.subject}</h3>
                    <p><strong>From:</strong> ${mail.from}</p>
                    <p><strong>To:</strong> ${mail.to.join(', ')}</p>
                    <p><strong>Cc:</strong> ${mail.cc ? mail.cc.join(', ') : ''}</p>
                    <p><strong>Bcc:</strong> ${mail.bcc ? mail.bcc.join(', ') : ''}</p>
                    <iframe style="width:100%; height:70vh; border:1px solid #ccc;"
                            srcdoc="${mail.body_html || '<pre>'+mail.body_text+'</pre>'}"></iframe>
                `;
            });
    });
});
</script>