@props([
    'contactInfo'
])<x-layouts.app>


    <section class="contact-page">

        <div class="contact-header">
            <h1>Contact Us</h1>
            <p>We'd love to hear from you</p>
        </div>

        <div class="contact-grid">

            {{-- Information --}}
            <div class="contact-info">

                <div class="info-card">
                    <h3>📍 Address</h3>
                    <p>{{ $contactInfo->address }}</p>
                </div>

                <div class="info-card">
                    <h3>📞 Phone</h3>
                    <p>{{ $contactInfo->phone }}</p>
                </div>

                <div class="info-card">
                    <h3>✉️ Email</h3>
                    <p>{{ $contactInfo->email }}
                </div>

                <div class="info-card">
                    <h3>🕒 Working Hours</h3>
                    <p>Everyday: {{ $contactInfo->start_working_hours }} - {{ $contactInfo->end_working_hours }}</p>
                </div>

                <div class="contact-actions">
                    <a href="tel:+963900000000" class="contact-btn">
                        Call Us
                    </a>

                    <a
                        href="{{ $contactInfo->google_map }}"
                        target="_blank"
                        class="contact-btn secondary-btn"
                    >
                        Open in Maps
                    </a>
                </div>

            </div>

            {{-- Map --}}
            <div class="map-container">

                <iframe
                    src="{{ $contactInfo->google_map }}"
                    loading="lazy"
                    allowfullscreen>
                </iframe>

            </div>

        </div>

        {{-- Contact Form --}}
        <div class="contact-form-section">

            <h2>Send Us a Message</h2>

            <form class="contact-form">

                <input
                    type="text"
                    placeholder="Your Name"
                    required
                >

                <input
                    type="email"
                    placeholder="Your Email"
                    required
                >

                <textarea
                    rows="6"
                    placeholder="Your Message"
                    required
                ></textarea>

                <button type="submit">
                    Send Message
                </button>

            </form>

        </div>

    </section>


</x-layouts.app>