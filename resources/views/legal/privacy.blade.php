<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-background text-foreground">
    <div class="container mx-auto px-4 py-12 max-w-4xl">
        <div class="mb-8">
            <a href="/" class="text-primary hover:underline">&larr; Back to Home</a>
        </div>

        <h1 class="text-4xl font-bold mb-4">Privacy Policy</h1>
        <p class="text-muted-foreground mb-8">Last updated: {{ now()->format('F d, Y') }}</p>

        <div class="prose prose-slate max-w-none">
            <h2 class="text-2xl font-semibold mt-8 mb-4">1. Information We Collect</h2>
            <p class="mb-4">
                We collect information that you provide directly to us when you create an account, including:
            </p>
            <ul class="list-disc pl-6 mb-4">
                <li>Name and email address</li>
                <li>Tenant information (names, contact details, rental amounts)</li>
                <li>Payment records and transaction history</li>
                <li>Documents uploaded to the system</li>
            </ul>

            <h2 class="text-2xl font-semibold mt-8 mb-4">2. How We Use Your Information</h2>
            <p class="mb-4">We use the information we collect to:</p>
            <ul class="list-disc pl-6 mb-4">
                <li>Provide, maintain, and improve our services</li>
                <li>Process and manage rental payments</li>
                <li>Store and organize tenant documents</li>
                <li>Send you technical notices and support messages</li>
                <li>Respond to your comments and questions</li>
            </ul>

            <h2 class="text-2xl font-semibold mt-8 mb-4">3. Data Storage and Security</h2>
            <p class="mb-4">
                We store your data securely using industry-standard practices:
            </p>
            <ul class="list-disc pl-6 mb-4">
                <li>All data is encrypted in transit using SSL/TLS</li>
                <li>Documents are stored securely on Cloudinary's servers</li>
                <li>Database backups are performed regularly</li>
                <li>Access to your data is restricted to authorized personnel only</li>
            </ul>

            <h2 class="text-2xl font-semibold mt-8 mb-4">4. Data Sharing</h2>
            <p class="mb-4">
                We do not sell, trade, or rent your personal information to third parties. We may share your information
                only in the following circumstances:
            </p>
            <ul class="list-disc pl-6 mb-4">
                <li>With your explicit consent</li>
                <li>To comply with legal obligations</li>
                <li>
                    With service providers who assist in operating our platform:
                    <ul class="list-disc pl-6 mt-2">
                        <li>
                            <strong>Cloudinary:</strong> For secure document and file storage. Your uploaded documents
                            (tenant agreements, ID documents, photos) are stored on Cloudinary's secure servers.
                        </li>
                        <li>
                            <strong>Lemon Squeezy:</strong> For payment processing and billing management. We do not
                            store full credit card numbers on our servers; all payments are processed securely by
                            Lemon Squeezy in compliance with PCI-DSS standards.
                        </li>
                    </ul>
                </li>
            </ul>

            <h2 class="text-2xl font-semibold mt-8 mb-4">5. Your Rights</h2>
            <p class="mb-4">You have the right to:</p>
            <ul class="list-disc pl-6 mb-4">
                <li>Access your personal data</li>
                <li>Correct inaccurate data</li>
                <li>Request deletion of your data</li>
                <li>Export your data</li>
                <li>Withdraw consent at any time</li>
            </ul>

            <h2 class="text-2xl font-semibold mt-8 mb-4">6. Cookies</h2>
            <p class="mb-4">
                We use cookies and similar technologies to maintain your session and improve your experience. You can
                control cookies through your browser settings.
            </p>

            <h2 class="text-2xl font-semibold mt-8 mb-4">7. Children's Privacy</h2>
            <p class="mb-4">
                Our service is not intended for children under 18. We do not knowingly collect personal information from
                children.
            </p>

            <h2 class="text-2xl font-semibold mt-8 mb-4">8. Changes to This Policy</h2>
            <p class="mb-4">
                We may update this privacy policy from time to time. We will notify you of any changes by posting the
                new policy on this page.
            </p>

            <h2 class="text-2xl font-semibold mt-8 mb-4">9. Contact Us</h2>
            <p class="mb-4">
                If you have any questions about this Privacy Policy, please contact us at:
            </p>
            <p class="mb-4">
                Email: <a href="mailto:support@tenantbox.com"
                    class="text-primary hover:underline">support@tenantbox.com</a>
            </p>
        </div>
    </div>
</body>

</html>
