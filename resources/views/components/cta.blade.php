@props(['contactInfo'])
<section class="contact-page">
    <div class="contact-header"><span class="eyebrow">Come say hello</span><h2>We'd love to hear from you.</h2><p>Questions, directions or planning a visit? Here's how to reach us.</p></div>
    <div class="contact-grid">
        <div class="contact-info">
            <article class="info-card"><span class="contact-label">VISIT</span><h3>Our address</h3><p>{{ $contactInfo->address }}</p></article>
            <article class="info-card"><span class="contact-label">CALL</span><h3>Phone</h3><p>{{ $contactInfo->phone }}</p></article>
            <article class="info-card"><span class="contact-label">WRITE</span><h3>Email</h3><p>{{ $contactInfo->email }}</p></article>
            <article class="info-card"><span class="contact-label">OPENING HOURS</span><h3>When to visit</h3><p>Every day · {{ $contactInfo->start_working_hours }} – {{ $contactInfo->end_working_hours }}</p></article>
            <div class="contact-actions">
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactInfo->phone ?? '') }}" class="contact-btn">Call the restaurant</a>
                <a href="{{ $contactInfo->google_map }}" target="_blank" rel="noopener noreferrer" class="contact-btn secondary-btn">Get directions</a>
            </div>
        </div>
        <div class="map-container"><iframe src="{{ $contactInfo->google_map }}" title="Foodia location map" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
    </div>
</section>