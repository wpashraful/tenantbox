<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refund Policy - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-background text-foreground">
    <div class="container mx-auto px-4 py-12 max-w-4xl">
        <div class="mb-8">
            <a href="/" class="text-primary hover:underline">&larr; Back to Home</a>
        </div>

        <h1 class="text-4xl font-bold mb-4">Refund Policy</h1>
        <p class="text-muted-foreground mb-8">Last updated: {{ now()->format('F d, Y') }}</p>

        <div class="prose prose-slate max-w-none">
            <h2 class="text-2xl font-semibold mt-8 mb-4">No Refund Policy</h2>
            <p class="mb-4">
                All sales of {{ config('app.name') }} subscriptions and services are final. We do not offer refunds for
                any subscription fees or service charges.
            </p>

            <h2 class="text-2xl font-semibold mt-8 mb-4">Why No Refunds?</h2>
            <p class="mb-4">
                As a SaaS (Software as a Service) platform, we provide immediate access to our full suite of features
                upon subscription. Once you have access to the service, we cannot "take back" that access retroactively.
            </p>

            <h2 class="text-2xl font-semibold mt-8 mb-4">Free Trial</h2>
            <p class="mb-4">
                We encourage you to take advantage of our free trial period (if available) to evaluate whether
                {{ config('app.name') }} meets your needs before committing to a paid subscription.
            </p>

            <h2 class="text-2xl font-semibold mt-8 mb-4">Cancellation</h2>
            <p class="mb-4">
                While we do not offer refunds, you may cancel your subscription at any time:
            </p>
            <ul class="list-disc pl-6 mb-4">
                <li>Your access will continue until the end of your current billing period</li>
                <li>You will not be charged for subsequent billing periods</li>
                <li>Your data will be retained for 30 days after cancellation</li>
                <li>You can export your data before cancellation</li>
            </ul>

            <h2 class="text-2xl font-semibold mt-8 mb-4">Exceptions</h2>
            <p class="mb-4">
                Refunds may be considered only in the following exceptional circumstances:
            </p>
            <ul class="list-disc pl-6 mb-4">
                <li>Duplicate charges due to technical errors</li>
                <li>Charges made after cancellation due to system errors</li>
                <li>Service was completely unavailable for an extended period</li>
            </ul>
            <p class="mb-4">
                All exception requests must be submitted within 7 days of the charge and will be reviewed on a
                case-by-case basis.
            </p>

            <h2 class="text-2xl font-semibold mt-8 mb-4">Billing Disputes</h2>
            <p class="mb-4">
                If you believe you have been incorrectly charged, please contact us immediately at:
            </p>
            <p class="mb-4">
                Email: <a href="mailto:billing@tenantbox.com"
                    class="text-primary hover:underline">billing@tenantbox.com</a>
            </p>
            <p class="mb-4">
                We will investigate all billing disputes promptly and work with you to resolve any issues.
            </p>

            <h2 class="text-2xl font-semibold mt-8 mb-4">Contact Us</h2>
            <p class="mb-4">
                If you have questions about this Refund Policy, please contact us at:
            </p>
            <p class="mb-4">
                Email: <a href="mailto:support@tenantbox.com"
                    class="text-primary hover:underline">support@tenantbox.com</a>
            </p>
        </div>
    </div>
</body>

</html>
