// Cloudflare Turnstile bot check. Tarkin refuses a message without a valid
// token once its TURNSTILE_SECRET_KEY is set; that is what stops scripts that
// post to the endpoint directly. Cloudflare's script (loaded after this file,
// see contact.html) calls awTurnstileReady. A token is good for one
// submission, so the widget is reset after each send.
let turnstileWidget = null;
let turnstileFailed = false;
window.awTurnstileReady = function () {
    const box = document.getElementById('contact-turnstile');
    if (!box || !box.dataset.sitekey) return;
    turnstileWidget = window.turnstile.render(box, {
        sitekey: box.dataset.sitekey,
        theme: 'dark',
        appearance: 'interaction-only',
        action: 'contact',
        callback: function () { turnstileFailed = false; },
        'error-callback': function () { turnstileFailed = true; },
    });
};

document.getElementById('contact-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const form = e.target;
    const btn = form.querySelector('button[type=submit]');
    const msg = document.getElementById('contact-msg');
    // '' while the check is still running; with no widget (no site key, script
    // blocked, widget failed) send without a token and let Tarkin decide.
    const turnstileToken = turnstileWidget === null ? '' : window.turnstile.getResponse(turnstileWidget) || '';
    if (turnstileWidget !== null && !turnstileToken && !turnstileFailed) {
        msg.textContent = 'One moment: our spam check is still running. Please try again in a few seconds.';
        msg.className = 'text-center text-sm font-semibold text-red-400';
        return;
    }
    btn.disabled = true;
    msg.className = 'text-center text-sm font-semibold hidden';
    try {
        const res = await fetch('https://tarkin.mwtatooine.net/contact', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                name: form.name.value,
                email: form.email.value,
                subject: form.subject.value,
                message: form.message.value + '\n\nSent from app-works.app',
                turnstile_token: turnstileToken
            })
        });
        const data = await res.json();
        if (data.success) {
            // GA4's recommended lead event; mark it as a key event in GA Admin.
            // No form fields are sent: they are free text and may hold personal data.
            if (typeof window.gtag === 'function') {
                window.gtag('event', 'generate_lead', { form_id: 'contact-form' });
            }
            msg.textContent = 'Message sent! We\'ll be in touch soon.';
            msg.className = 'text-center text-sm font-semibold text-green-400';
            form.reset();
        } else {
            msg.textContent = data.error || data.message || 'Something went wrong. Please try again.';
            msg.className = 'text-center text-sm font-semibold text-red-400';
        }
    } catch (err) {
        msg.textContent = 'Failed to send. Please check your connection and try again.';
        msg.className = 'text-center text-sm font-semibold text-red-400';
    } finally {
        if (turnstileWidget !== null) window.turnstile.reset(turnstileWidget);
        btn.disabled = false;
    }
});
