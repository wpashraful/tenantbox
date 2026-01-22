<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title inertia>{{ config('app.name', 'TenantBox') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @routes
    @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
    @inertiaHead

    <!-- Structured Data (JSON-LD) for SEO -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "SoftwareApplication",
      "name": "TenantBox",
      "applicationCategory": "BusinessApplication",
      "operatingSystem": "Web",
      "offers": {
        "@@type": "Offer",
        "price": "0",
        "priceCurrency": "USD",
        "description": "Free trial for up to 5 tenants"
      },
      "aggregateRating": {
        "@@type": "AggregateRating",
        "ratingValue": "4.8",
        "ratingCount": "150"
      },
      "description": "Modern rental property management software that helps landlords manage tenants, track rent payments, and automate reminders.",
      "url": "https://tenantbox.site",
      "screenshot": "https://tenantbox.site/images/seo/screenshot.jpg",
      "featureList": [
        "Tenant Management",
        "Payment Tracking",
        "Automated Reminders",
        "Financial Reports",
        "Multi-Property Support",
        "Secure Data Storage"
      ]
    }
    </script>

    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "Organization",
      "name": "TenantBox",
      "url": "https://tenantbox.site",
      "logo": "https://tenantbox.site/images/logo.png",
      "sameAs": [
        "https://facebook.com/tenantbox",
        "https://twitter.com/tenantbox",
        "https://linkedin.com/company/tenantbox"
      ],
      "contactPoint": {
        "@@type": "ContactPoint",
        "email": "support@tenantbox.site",
        "contactType": "Customer Support"
      }
    }
    </script>
</head>

<body class="font-sans antialiased">
    @inertia
</body>

</html>
