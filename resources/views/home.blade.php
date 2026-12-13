<x-layouts.app>

    <x-navbar />

    <x-hero />

    <x-rating />

    <x-offers :foodsOffers="$foodsOffers" />
    
    <x-featured-menu :foodsFeatured="$foodsFeatured" />

    <x-menu :foodsAvailable="$foodsAvailable" :categories="$categories" />

    <x-chef />

    <x-delivery />

    <x-testimonials />

    <x-gallery />


    <x-cta :contactInfo="$contactInfo" />

    <x-footer />

</x-layouts.app>