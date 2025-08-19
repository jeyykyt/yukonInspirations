{{-- resources/views/partials/contact.blade.php --}}
<section id="contact-us" class="contact-section">
    <div class="contact-wrapper container">
        <div class="contact-image">
            <img
                src="{{ asset('images/blogs/3.jpg') }}"
                alt="Kristen Sinclair"
            >
        </div>
        <div class="contact-info reveal">
            <h2 class="reveal">Kristen Sinclair</h2>
            <p class="title reveal">Photographer, Mentor, Owner</p>

            <div class="social-icons">
                <a
                    class="reveal"
                    href="https://www.instagram.com/yukoninspirations/"
                    target="_blank"
                    rel="noopener"
                    aria-label="Instagram"
                >
                    <i class="fab fa-instagram"></i>
                </a>
                <a
                    class="reveal"
                    href="https://www.facebook.com/yukoninspirations1"
                    target="_blank"
                    rel="noopener"
                    aria-label="Facebook"
                >
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a
                    class="reveal"
                    href="https://www.tiktok.com/@yukoninspiration"
                    target="_blank"
                    rel="noopener"
                    aria-label="TikTok"
                >
                    <i class="fab fa-tiktok"></i>
                </a>
            </div>

            <div class="contact-info contact-form reveal">
                <p class="title reveal">We’ll get back to you shortly.</p>

                @if(session('status'))
                    <div class="contact-alert success">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="contact-alert error">
                        @foreach ($errors->all() as $e)
                            <div>{{ $e }}</div>
                        @endforeach
                    </div>
                @endif

                <form id="contact-form" action="{{ route('contacts-submit') }}" method="POST" class="contact-form">
                    @csrf

                    <div class="form-group">
                        <input type="text" name="full_name" placeholder="Full Name"
                               value="{{ old('full_name') }}" required>
                    </div>

                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email Address"
                               value="{{ old('email') }}" required>
                    </div>

                    <div class="form-group">
                        <input type="tel" name="phone" placeholder="Phone Number"
                               value="{{ old('phone') }}"
                               inputmode="tel"
                               pattern="^((\+63|0)9\d{9}|(\+1)?\d{10})$"
                               title="PH (0XXXXXXXXXX or +63XXXXXXXXXX) or CA 10-digit (with/without +1)"
                               required>
                    </div>

                    <div class="form-group">
                        <textarea name="user_message" rows="5" placeholder="Message" required>{{ old('user_message') }}</textarea>
                    </div>

                    <button type="submit" class="btn-submit">Send Message</button>
                </form>
            </div>

        </div>
    </div>
</section>


{{-- Loading Modal --}}
<div id="loading-modal">
    <div class="modal-content">
        <div class="spinner" id="modal-spinner"></div>
        <div id="modal-message">Sending…</div>
        <button id="modal-close">Close</button>
    </div>
</div>




<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form    = document.getElementById('contact-form')
            || document.querySelector('#contact-us form.contact-form');
        if (!form) return;

        const modal   = document.getElementById('loading-modal');
        const spinner = document.getElementById('modal-spinner');
        const msg     = document.getElementById('modal-message');
        const closeBtn= document.getElementById('modal-close');

        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            form.querySelector('button[type=submit]').disabled = true;

            if (modal && spinner && msg && closeBtn) {
                // SHOW modal
                modal.style.display = 'flex';
                spinner.style.display = 'block';

                msg.style.removeProperty('display');      // ensure it's not display:none
                msg.style.color = '#4b5a45';              // set a visible color
                msg.textContent = 'Sending…';

                closeBtn.style.display = 'none';

            }

            const data = new FormData(form);

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': data.get('_token'),
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: data
                });

                // Parse either JSON or text (for safety)
                let payload = null, text = await res.text();
                try { payload = JSON.parse(text); } catch {}
                if (!res.ok) throw { res, payload, text };

                if (spinner) spinner.style.display = 'none';
                if (msg) { msg.style.color = 'green'; msg.textContent = payload?.message || 'Sent!'; }
                if (closeBtn) closeBtn.style.display = 'inline-block';
                form.reset();

            } catch (err) {
                if (spinner) spinner.style.display = 'none';
                if (msg) {
                    msg.style.color = 'red';
                    if (err?.res?.status === 422 && err?.payload?.errors) {
                        msg.innerHTML = Object.values(err.payload.errors).flat().map(m=>`<div>${m}</div>`).join('');
                    } else {
                        msg.textContent = err?.payload?.message || err?.text || 'Oops—something went wrong.';
                    }
                }
                if (closeBtn) closeBtn.style.display = 'inline-block';
            } finally {
                form.querySelector('button[type=submit]').disabled = false;
            }
        });

        if (closeBtn) closeBtn.addEventListener('click', () => { if (modal) modal.style.display = 'none'; });
    });
</script>

