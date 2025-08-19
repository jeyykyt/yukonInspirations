<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Testimonials Slider</title>
    <style>
        /* ── DESKTOP (unchanged) ───────────────────────────────────────────────── */
        .testimonial-section {
            background-color: #5a6f5a;
            padding: 3rem;
            font-family: 'Cormorant Garamond', serif;
            position: relative;
            overflow: hidden;
        }
        .testimonial-card-wrapper {
            max-width: 1080px;
            margin: 0 auto;
            padding: 16px;
        }
        .testimonial-card {
            display: flex;
            background-color: #a28f70;
            padding: 50px 0;
        }
        .testimonial-image {
            flex: 1;
            margin-left: -100px;
        }
        .testimonial-image img {
            display: block;
            width: 100%;
            height: 500px;
            object-fit: cover;
        }
        .testimonial-content {
            flex: 0.66;
            padding: 2rem;
            color: #faf3e8;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .testimonial-text {
            font-size: 3rem;
            line-height: 1;
            margin: 0 0 1rem;
        }

        .ellen{
            font-size: 2rem;

        }

        .teela{
            font-size: 1.9rem;

        }
        .testimonial-author {
            font-size: 2rem;
            font-weight: 600;
            margin: 1rem 0 0 0;
        }
        .testimonial-slider {
            display: flex;
            transition: transform 0.5s ease-in-out;
        }
        .testimonial-slide {
            flex: 0 0 100%;
            box-sizing: border-box;
        }
        .slider-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0,0,0,0.4);
            color: #fff;
            border: none;
            width: 2.5rem;
            height: 2.5rem;
            font-size: 1.5rem;
            cursor: pointer;
            z-index: 10;
        }
        .prev-btn { left: 1rem; }
        .next-btn { right: 1rem; }


        /* ── TABLET & MOBILE (≤992px) ───────────────────────────────────────────── */
        @media (max-width: 992px) {
            /* 1) Remove outer padding so full-screen slides */
            .testimonial-section {
                padding: 0;
                margin-top: 90px;
            }

            /* 2) Each slide = full viewport height */
            .testimonial-slide {
                flex: 0 0 100%;
                height: auto;
            }

            /* 3) Card stacks vertically & fills slide */
            .testimonial-card {
                flex-direction: column;
                height: 100%;
                padding: 0;
                margin: 0;
                align-items: center !important;
            }

            /* 4) Image = top 75% of viewport */
            .testimonial-image {
                flex: 3;
                margin: 0;
            }
            .testimonial-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            /* 5) Text = bottom 25%, centered */
            .testimonial-content {
                flex: 1;
                padding: 1rem;
                text-align: center !important;
                display: flex;
                flex-direction: column;
                justify-content: center !important;
                align-content: center !important;

            }
            .testimonial-text {
                font-size: 2rem;
                line-height: 1.3;
                margin: 0 0 1rem;
                align-content: center;
            }
            .testimonial-author {
                font-size: 1.2rem;
            }

            /* 6) Kill wrapper spacing so slides span edge-to-edge */
            .testimonial-card-wrapper {
                max-width: 100%;
                padding: 0;
                margin: 0;
            }

            /* 7) Re-center nav arrows mid-height of the slide */
            .slider-btn {
                top: 50%;
                bottom: auto;
                transform: translateY(-50%);
            }

            .ellen{
                font-size: 1.5rem;

            }

            .teela{
                font-size: 1.4rem;

            }
        }
    </style>
</head>
<body>

<section id="testimonials" class="testimonial-section">


    <div class="testimonial-slider">
        <!-- Slide #1 -->
        <div class="testimonial-slide">
            <div class="testimonial-card-wrapper">
                <div class="testimonial-card">
                    <div class="testimonial-image">
                        <img src="{{ asset('images/testimonials/ellen.jpg') }}" alt=" Ellen T">
                    </div>
                    <div class="testimonial-content">
                        <p class="testimonial-text ellen">
                            <strong> Kristen is amazing! </strong>
                           <br> She is friendly and funny which makes you very comfortable to talk to her during the photoshoot.

                        </p>
                        <p class="testimonial-text ellen">
                           She respects your ideas and brings the best in every photo she takes.
                            <br>I definitely recommend her to anyone without a shred of doubt!
                        </p>

                        <p class="testimonial-author"> Ellen T.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide #2 -->
        <div class="testimonial-slide">
            <div class="testimonial-card-wrapper">
                <div class="testimonial-card">
                    <div class="testimonial-image">
                        <img src="{{ asset('images/testimonials/jodi.jpg') }}" alt="Jodi G.">
                    </div>
                    <div class="testimonial-content">
                        <p class="testimonial-text">
                            The photos are beautiful,
                            Kristen captured the girls very well.
                        </p>
                        <p class="testimonial-author">Jodi G.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide #3 -->
        <div class="testimonial-slide">
            <div class="testimonial-card-wrapper">
                <div class="testimonial-card">
                    <div class="testimonial-image">
                        <img src="{{ asset('images/testimonials/teela.jpg') }}" alt="Teela S.">
                    </div>
                    <div class="testimonial-content">
                        <p class="testimonial-text teela">
                            Kristen did an excellent job taking our family photos for our wedding reception.

                        </p>

                        <p class="testimonial-text teela">
                           The conditions were less than ideal,
                            and we had a lot of combinations that needed to be captured in very little time.
                        </p>
                        <p class="testimonial-author">Teela S.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide #4 -->
        <div class="testimonial-slide">
            <div class="testimonial-card-wrapper">
                <div class="testimonial-card">
                    <div class="testimonial-image">
                        <img src="{{ asset('images/testimonials/lukiah.jpg') }}" alt="Lukiah G">
                    </div>
                    <div class="testimonial-content">
                        <p class="testimonial-text">
                            I love my photos with my horses and other animals!

                        </p> <p class="testimonial-text">
                            They are beautiful!

                        </p>
                        <p class="testimonial-author">Lukiah G.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- slider controls -->
    <button class="slider-btn prev-btn" aria-label="Previous">‹</button>
    <button class="slider-btn next-btn" aria-label="Next">›</button>
</section>


<script>
    document.addEventListener('DOMContentLoaded', () => {
        const slider    = document.querySelector('.testimonial-slider');
        const slides    = Array.from(slider.children);
        const prevBtn   = document.querySelector('.prev-btn');
        const nextBtn   = document.querySelector('.next-btn');
        const slideCount = slides.length;

        // 1) Clone first & last
        const firstClone = slides[0].cloneNode(true);
        const lastClone  = slides[slideCount-1].cloneNode(true);
        slider.appendChild(firstClone);
        slider.insertBefore(lastClone, slides[0]);

        // 2) Set up index & initial position
        let index = 1;  // we’re showing the *real* first slide
        slider.style.transform = `translateX(-${index * 100}%)`;

        // give it a moment then re-enable transition
        setTimeout(() => {
            slider.style.transition = 'transform 0.5s ease-in-out';
        }, 0);

        // 3) Next / Prev handlers
        nextBtn.addEventListener('click', () => {
            index++;
            slider.style.transform = `translateX(-${index * 100}%)`;
        });
        prevBtn.addEventListener('click', () => {
            index--;
            slider.style.transform = `translateX(-${index * 100}%)`;
        });

        // 4) On transition end, snap if we hit a clone
        slider.addEventListener('transitionend', () => {
            // If we moved past the last real slide…
            if (index === slideCount + 1) {
                slider.style.transition = 'none';    // turn off animation
                index = 1;                           // jump to real first
                slider.style.transform = `translateX(-${index * 100}%)`;
                // re-enable transition
                setTimeout(() => slider.style.transition = 'transform 0.5s ease-in-out', 0);
            }
            // If we moved before the first real slide…
            if (index === 0) {
                slider.style.transition = 'none';
                index = slideCount;                  // jump to real last
                slider.style.transform = `translateX(-${index * 100}%)`;
                setTimeout(() => slider.style.transition = 'transform 0.5s ease-in-out', 0);
            }
        });

        // 5) Optional auto-scroll every 5s
        let auto = setInterval(() => nextBtn.click(), 5000);
        // pause on hover
        slider.addEventListener('mouseenter', () => clearInterval(auto));
        slider.addEventListener('mouseleave', () => auto = setInterval(() => nextBtn.click(), 5000));
    });
</script>



</body>
</html>
