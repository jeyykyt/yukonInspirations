<section class="guide-details reveal">
    <div class="guide-details-inner reveal">
        <h2 class="guide-title reveal">WHAT TO EXPECT</h2>
        <p class="guide-text reveal">
            Even the most passionate photographers hit roadblocks. If you’ve ever struggled with harsh light, stiff poses, or photos that don’t feel quite right, you’re not alone. This free guide walks you through the most common beginner mistake... and the exact tools and tips to overcome them with confidence. From light to lens, posing to composition; it’s all here, told through a professional portrait photographer’s lens, with years of experience in soulful, story-rich photography.
        </p>

        <h3 class="guide-subtitle reveal">WHAT YOU’LL LEARN:</h3>
        <ul class="guide-list reveal">
            <li class="reveal">How to finally leave Auto Mode behind</li>
            <li class="reveal">Ways to master natural light, even in harsh midday sun</li>
            <li class="reveal">Simple tricks to flatter every body type and facial angle</li>
            <li class="reveal">Pro composition and cropping rules that elevate your images instantly</li>
            <li class="reveal">The single biggest mistake photographers make online (and how to avoid it)</li>
        </ul>

        <a href="#" id="downloadBtn2" class="btn btn-outline-green reveal">
            Download Your Free Copy Now
        </a>
    </div>
</section>


<div id="emailModal" class="modal hidden">
    <div class="modal-content">
        <span id="closeModal" class="close-btn">&times;</span>
        <h2>Enter your e-mail to download</h2>

        {{-- Placeholder where we will inject the form --}}
        <div id="si_form_container"></div>
    </div>
</div>

<section class="founder-section-free ">
    <div class="founder-container-free reveal">
        <div class="founder-image-free reveal">
            <img src="{{ asset('images/home/kristen.jpg') }}" alt="Kristen portrait">
        </div>
        <div class="founder-text-free reveal">
            <h2 class="founder-title-free reveal">Welcome!</h2>
            <p class="founder-bio-free reveal">
                I’m  <strong>Kristen</strong>, a portrait photographer, teacher and mentor based in Whitehorse, Yukon, with over a decade of experience creating timeless memories for my clients. My journey has been a blend of professional training and self-taught exploration, driven by a deep love for capturing connection and telling meaningful stories through imagery. As a teacher, I'm passionate about meeting students exactly where they’re at. I believe learning should feel encouraging, hands-on, and personal, and I’m here to help you grow with confidence, creativity, and purpose.
            </p>

        </div>
    </div>
</section>

<script>


    // Open modal & inject form instantly
    document.getElementById('downloadBtn2').addEventListener('click', e => {
        e.preventDefault();
        if (!modalContainer.contains(embeddedForm)) {
            embeddedForm.style.removeProperty('display');
            embeddedForm.style.removeProperty('visibility');
            modalContainer.appendChild(embeddedForm);
        }
        document.getElementById('emailModal').classList.remove('hidden');
    });

    // Close modal on ×
    document.getElementById('closeModal').addEventListener('click', () => {
        document.getElementById('emailModal').classList.add('hidden');
    });
    // Close modal when clicking outside content
    window.addEventListener('click', e => {
        if (e.target.id === 'emailModal') {
            document.getElementById('emailModal').classList.add('hidden');
        }
    });

    // If systeme.io just redirected back with ?download=1, auto-launch the file download
    @if($shouldDownload)
    window.addEventListener('DOMContentLoaded', () => {
        // Hide the modal (in case it somehow showed)
        document.getElementById('emailModal').classList.add('hidden');
        // Trigger the download
        window.location.href = "{{ route('free-guide.download') }}";
    });
    @endif
</script>
