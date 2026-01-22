<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms of Service - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-background text-foreground">
    <div class="container mx-auto px-4 py-12 max-w-4xl">
        <div class="mb-8">
            <a href="/" class="text-primary hover:underline">&larr; Back to Home</a>
        </div>

        <h1 class="text-4xl font-bold mb-4">Terms of Service</h1>
        <p class="text-muted-foreground mb-8">Last updated: {{ now()->format('F d, Y') }}</p>

        <div class="prose prose-slate max-w-none">
            <h2 class="text-2xl font-semibold mt-8 mb-4">1. Acceptance of Terms</h2>
            <p class="mb-4">
                By accessing and using {{ config('app.name') }}, you accept and agree to be bound by the terms and
                provision of this agreement.
            </p>

            <h2 class="text-2xl font-semibold mt-8 mb-4">2. Use License</h2>
            <p class="mb-4">
                Permission is granted to use {{ config('app.name') }} for personal or commercial rental property
                management purposes. This license shall automatically terminate if you violate any of these
                restrictions.
            </p>

            <h2 class="text-2xl font-semibold mt-8 mb-4">3. User Accounts</h2>
            <p class="mb-4">You are responsible for:</p>
            <ul class="list-disc pl-6 mb-4">
                <li>Maintaining the confidentiality of your account credentials</li>
                <li>All activities that occur under your account</li>
                <li>Ensuring the accuracy of information you provide</li>
                <li>Notifying us immediately of any unauthorized use</li>
            </ul>

            <h2 class="text-2xl font-semibold mt-8 mb-4">4. Acceptable Use</h2>
            <p class="mb-4">You agree NOT to:</p>
            <ul class="list-disc pl-6 mb-4">
                <li>Use the service for any illegal purposes</li>
                <li>Attempt to gain unauthorized access to any part of the service</li>
                <li>Upload malicious code or viruses</li>
                <li>Harass, abuse, or harm other users</li>
                <li>Violate any applicable laws or regulations</li>
            </ul>

            <h2 class="text-2xl font-semibold mt-8 mb-4">5. Service Availability</h2>
            <p class="mb-4">
                We strive to provide uninterrupted service, but we do not guarantee that the service will be available
                at all times. We reserve the right to modify or discontinue the service with or without notice.
            </p>

            <h2 class="text-2xl font-semibold mt-8 mb-4">6. Data Ownership</h2>
            <p class="mb-4">
                You retain all rights to the data you input into {{ config('app.name') }}. We claim no ownership over
                your tenant information, payment records, or uploaded documents.
            </p>

            <h2 class="text-2xl font-semibold mt-8 mb-4">7. Limitation of Liability</h2>
            <p class="mb-4">
                {{ config('app.name') }} shall not be liable for any indirect, incidental, special, consequential, or
                punitive damages resulting from your use or inability to use the service.
            </p>

            <h2 class="text-2xl font-semibold mt-8 mb-4">8. Termination</h2>
            <p class="mb-4">
                We reserve the right to terminate or suspend your account immediately, without prior notice, for conduct
                that we believe violates these Terms of Service or is harmful to other users, us, or third parties.
            </p>

            <h2 class="text-2xl font-semibold mt-8 mb-4">9. Changes to Terms</h2>
            <p class="mb-4">
                We reserve the right to modify these terms at any time. We will notify users of any material changes via
                email or through the service.
            </p>

            <h2 class="text-2xl font-semibold mt-8 mb-4">10. Governing Law</h2>
            <p class="mb-4">
                These terms shall be governed by and construed in accordance with applicable laws, without regard to its
                conflict of law provisions.
            </p>

            <h2 class="text-2xl font-semibold mt-8 mb-4">11. Contact Information</h2>
            <p class="mb-4">
                For questions about these Terms of Service, please contact us at:
            </p>
            <p class="mb-4">
                Email: <a href="mailto:support@tenantbox.com"
                    class="text-primary hover:underline">support@tenantbox.com</a>
            </p>
        </div>
    </div>
</body>

</html>
