{{-- resources/views/home.blade.php --}}
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yukon Inspirations</title>

    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-pViX6V0QYTXZ5a0jLoPEv8da5XQ5qz3DP2qR+5uyl6l2OZSB7/W6HVpl+oXsmhFuifFZx+53Xhc+zjXagBkK5g=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    />
    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/testimonials.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/investments.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/contacts.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/mentoring.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/blogs.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/mini-sessions-promo.css') }}">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

{{-- Navbar --}}
@include('layouts.header')

{{-- Mini-Session Popup --}}
<div id="mini-popup" class="mini-popup" aria-hidden="true" hidden>
    <div class="mini-popup__backdrop" data-close></div>

    <div class="mini-popup__dialog" role="dialog" aria-modal="true"
         aria-labelledby="miniPopupTitle" aria-describedby="miniPopupDesc">
        <button class="mini-popup__x" type="button" aria-label="Close" data-close>&times;</button>

        <div class="mini-popup__media"
             style="background-image:url('{{ asset('images/portfolio/family/14.jpg') }}')"></div>

        <div class="mini-popup__body">
            <h3 id="miniPopupTitle">Mini Sessions</h3>
            <p id="miniPopupDesc">
                30-minute session · 8 hand-retouched images · One stunning Whitehorse location.<br>
                Dates: Aug 25 – Sept 9.
            </p>
            <a class="mini-popup__btn" href="{{ route('mini-sessions') }}">See details & reserve →</a>
        </div>
    </div>
</div>

{{-- Floating re-open button (fixed + draggable) --}}
<button id="mini-fab" class="mini-fab" type="button" aria-label="Open Mini Session promo" hidden>
    <!-- Bell icon -->
    <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M12 22a2 2 0 002-2h-4a2 2 0 002 2zm6-6V11a6 6 0 10-12 0v5l-2 2v1h16v-1l-2-2z"
              fill="currentColor"/>
    </svg>
    <!-- Notification badge -->
    <span id="mini-fab-badge" class="mini-fab__badge" aria-label="1 new">1</span>
</button>


{{-- Hero Section --}}
<section class="hero hero-invest" style="background-image: url('{{ asset('images/investments/hero2.jpg') }}');">
    <div class="hero-content reveal">
        <h1 class="hero-title reveal">COLLECTIONS</h1>
        <p class="hero-subtitle reveal">A COLLECTION IN MEMORIES <br>
            CRAFTED WITH INTENTION, CHERISHED FOR A LIFETIME.
        </p>
        @include('comp.sched-session-button')
    </div>
</section>

@include('layouts.investments.investment-content')


@include('layouts.footer')
<script>
    (function () {
        // ===== elements =====
        const popup = document.getElementById('mini-popup');
        const fab   = document.getElementById('mini-fab');
        const badge = document.getElementById('mini-fab-badge'); // red "1" badge

        // ===== config =====
        const OPEN_DELAY = 800;          // ms; auto-open after each refresh
        const DRAG_THRESHOLD = 3;        // px; movement beyond this counts as a drag
        const STORAGE_KEY_POS = 'miniFabPos';

        // ===== helpers =====
        const lockScroll = (on) => document.documentElement.style.overflow = on ? 'hidden' : '';
        const showFab = () => { if (fab) fab.hidden = false; };
        const hideFab = () => { if (fab) fab.hidden = true; };

        function openPopup() {
            if (!popup) return;
            popup.hidden = false;
            popup.setAttribute('aria-hidden', 'false');
            lockScroll(true);
            hideFab();
            if (badge) badge.style.display = 'none';  // hide badge when popup is open
        }

        function closePopup() {
            if (!popup) return;
            popup.hidden = true;
            popup.setAttribute('aria-hidden', 'true');
            lockScroll(false);
            showFab();                                // show the draggable icon
            if (badge) badge.style.display = '';      // <-- show the "1" again after close
        }

        // Auto-open once per refresh
        setTimeout(openPopup, OPEN_DELAY);

        // Close controls: backdrop & X button
        popup?.querySelectorAll('[data-close]').forEach((el) => {
            el.addEventListener('click', closePopup);
        });

        // Close on Esc
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && popup?.getAttribute('aria-hidden') === 'false') {
                closePopup();
            }
        });

        // ===== Draggable + clickable FAB (reopens popup) =====
        if (!fab) return;

        // restore last position (if saved)
        try {
            const saved = JSON.parse(localStorage.getItem(STORAGE_KEY_POS) || 'null');
            if (saved) setFabPos(saved.left, saved.top);
        } catch {}

        let dragging = false, moved = false, sx = 0, sy = 0, sl = 0, st = 0;
        const usePointer = 'PointerEvent' in window;

        if (usePointer) {
            fab.addEventListener('pointerdown', onPointerDown);
            fab.addEventListener('pointermove', onPointerMove);
            fab.addEventListener('pointerup', onPointerUp);
            fab.addEventListener('pointercancel', onPointerUp);
        } else {
            // mouse fallback
            fab.addEventListener('mousedown', onMouseDown);
            window.addEventListener('mousemove', onMouseMove);
            window.addEventListener('mouseup', onMouseUp);
            // touch fallback
            fab.addEventListener('touchstart', onTouchStart, {passive: true});
            window.addEventListener('touchmove', onTouchMove, {passive: false});
            window.addEventListener('touchend', onTouchEnd);
        }

        // keep on screen after viewport resize/rotation
        window.addEventListener('resize', () => {
            const r = fab.getBoundingClientRect();
            const pos = clampToViewport(r.left, r.top);
            setFabPos(pos.left, pos.top);
            saveFabPos();
        });

        // extra safety: clicking (without drag) reopens popup
        fab.addEventListener('click', () => {
            if (!dragging && !moved) openPopup();
        });

        // ===== implementations =====
        function setFabPos(left, top) {
            fab.style.position = 'fixed';
            fab.style.left = left + 'px';
            fab.style.top  = top  + 'px';
            fab.style.right = 'auto';
            fab.style.bottom = 'auto';
        }

        function clampToViewport(left, top) {
            const pad = 8;
            const w = window.innerWidth, h = window.innerHeight;
            const bw = fab.offsetWidth,  bh = fab.offsetHeight;
            return {
                left: Math.max(pad, Math.min(w - bw - pad, left)),
                top : Math.max(pad, Math.min(h - bh - pad, top))
            };
        }

        function saveFabPos() {
            try {
                const r = fab.getBoundingClientRect();
                localStorage.setItem(STORAGE_KEY_POS, JSON.stringify({ left: r.left, top: r.top }));
            } catch {}
        }

        // ----- pointer handlers -----
        function onPointerDown(e) {
            fab.setPointerCapture(e.pointerId);
            startDrag(e.clientX, e.clientY);
        }
        function onPointerMove(e) {
            if (!dragging) return;
            moveDrag(e.clientX, e.clientY);
            e.preventDefault(); // prevent accidental scroll while dragging
        }
        function onPointerUp(e) {
            endDrag(e.pointerId);
        }

        // ----- mouse fallback -----
        function onMouseDown(e) { startDrag(e.clientX, e.clientY); }
        function onMouseMove(e) { if (dragging) { moveDrag(e.clientX, e.clientY); e.preventDefault(); } }
        function onMouseUp()     { endDrag(); }

        // ----- touch fallback -----
        function onTouchStart(e) {
            const t = e.touches[0];
            startDrag(t.clientX, t.clientY);
        }
        function onTouchMove(e) {
            if (!dragging) return;
            const t = e.touches[0];
            moveDrag(t.clientX, t.clientY);
            e.preventDefault(); // keep page from scrolling while dragging
        }
        function onTouchEnd() { endDrag(); }

        // ----- shared drag logic -----
        function startDrag(cx, cy) {
            dragging = true; moved = false;
            sx = cx; sy = cy;
            const r = fab.getBoundingClientRect();
            sl = r.left; st = r.top;
            fab.classList.add('is-dragging');
        }

        function moveDrag(cx, cy) {
            const dx = cx - sx, dy = cy - sy;
            if (Math.abs(dx) > DRAG_THRESHOLD || Math.abs(dy) > DRAG_THRESHOLD) moved = true;
            const pos = clampToViewport(sl + dx, st + dy);
            setFabPos(pos.left, pos.top);
        }

        function endDrag(pointerId) {
            if (!dragging) return;
            if (usePointer && pointerId !== undefined) {
                try { fab.releasePointerCapture(pointerId); } catch {}
            }
            dragging = false;
            fab.classList.remove('is-dragging');

            // tap without movement -> treat as click
            if (!moved) openPopup();

            saveFabPos();
        }
    })();
</script>

{{-- Scripts --}}
@include('layouts.scripts')

</body>
</html>

