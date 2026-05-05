<?php
include_once 'api/assets/libs/db.config.php';

?>
<script type="application/ld+json">
    [{
            "@context": "https://schema.org",
            "@type": "FlightSchool",
            "name": "Lycoming Aviation",
            "alternateName": "Lycoming Aviation × Lycoming Aviation",
            "url": "<?= BASE_URL ?>",
            "logo": {
                "@type": "ImageObject",
                "url": "<?= BASE_URL ?>assets/images/logo.png"
            },
            "description": "Lycoming Aviation, is a DGCA-approved aviation academy in India offering CPL, PPL, and DGCA-focused pilot training.Also it have an tie-up with world-class training centres all over the world",
            "address": [{
                    "@type": "PostalAddress",
                    "streetAddress": "10/4, 1st floor, palaniappanagar, thiruvagoundanur-by-pass",
                    "addressLocality": "Salem",
                    "addressRegion": "Tamil Nadu",
                    "postalCode": "636005",
                    "addressCountry": "IN"
                },
                {
                    "@type": "PostalAddress",
                    "streetAddress": "10/4, 1st floor, palaniappanagar, thiruvagoundanur-by-pass",
                    "addressLocality": "Salem",
                    "addressRegion": "Tamil Nadu",
                    "postalCode": "636005",
                    "addressCountry": "IN"
                }
            ],
            "contactPoint": {
                "@type": "ContactPoint",
                "telephone": "+91 8925850808",
                "contactType": "customer service",
                "email": "Info@lycomingaviation.com",
                "areaServed": "IN",
                "availableLanguage": "en"
            },
            "sameAs": [
                "https://www.facebook.com/profile.php?id=61568844614282",
                "https://www.instagram.com/asetaviation/",
                "https://www.youtube.com/@LYCOMINGAVIATION"
            ],
            "offers": {
                "@type": "Offer",
                "name": "Commercial Pilot License Training",
                "description": "DGCA-approved CPL training with 200+ hours of flight experience.",
                "priceCurrency": "INR",
                "availability": "https://schema.org/InStock"
            }
        },
        {
            "@context": "https://schema.org",
            "@type": "BreadcrumbList",
            "itemListElement": [{
                "@type": "ListItem",
                "position": 1,
                "name": "Home",
                "item": "<?= BASE_URL ?>"
            }]
        }
    ]
</script>
<script>
    (function(w, d, s, l, i) {
        w[l] = w[l] || [];
        w[l].push({
            'gtm.start': new Date().getTime(),
            event: 'gtm.js'
        });
        var f = d.getElementsByTagName(s)[0],
            j = d.createElement(s),
            dl = l != 'dataLayer' ? '&l=' + l : '';
        j.async = true;
        j.src =
            'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
        f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-XXXXXXX');
</script>