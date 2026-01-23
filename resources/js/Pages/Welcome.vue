<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Building2, Users, DollarSign, BarChart3, Shield, Zap, CheckCircle2, ArrowRight, Star, ChevronDown } from 'lucide-vue-next';
import Button from '@/Components/ui/button.vue';

defineProps({
  canLogin: Boolean,
  canRegister: Boolean,
});

const features = [
  {
    icon: Users,
    title: 'Tenant Management',
    description: 'Easily manage all your tenants, leases, and property units in one place.',
  },
  {
    icon: DollarSign,
    title: 'Payment Tracking',
    description: 'Track rent payments, send reminders, and monitor outstanding balances automatically.',
  },
  {
    icon: BarChart3,
    title: 'Financial Reports',
    description: 'Get instant insights with detailed reports on collected rent, pending payments, and more.',
  },
  {
    icon: Shield,
    title: 'Secure & Reliable',
    description: 'Your data is protected with enterprise-grade security and regular backups.',
  },
  {
    icon: Zap,
    title: 'Automated Reminders',
    description: 'Send automatic payment reminders to tenants via email or SMS.',
  },
  {
    icon: Building2,
    title: 'Multi-Property Support',
    description: 'Manage multiple properties and units from a single dashboard.',
  },
];

const benefits = [
  'Save hours every month on rent collection',
  'Never miss a payment with automated tracking',
  'Professional receipts and invoices',
  'Real-time financial overview',
  'Mobile-friendly access anywhere',
  'Dedicated customer support',
];

const testimonials = [
  {
    name: 'Sarah Johnson',
    role: 'Managing 8 units',
    content: 'TenantBox saved me hours every month. The automated reminders are a game-changer! I can finally focus on growing my portfolio instead of chasing payments.',
    rating: 5,
    initials: 'SJ',
  },
  {
    name: 'Michael Chen',
    role: 'Property Owner',
    content: 'Best investment I\'ve made for my rental business. Everything is organized in one place, and my tenants love the professional receipts.',
    rating: 5,
    initials: 'MC',
  },
  {
    name: 'Emily Rodriguez',
    role: 'Managing 15 units',
    content: 'The document storage feature alone is worth it. No more lost paperwork or searching through emails. Highly recommend!',
    rating: 5,
    initials: 'ER',
  },
];

const howItWorks = [
  {
    step: 1,
    title: 'Sign Up Free',
    description: 'Create your account in 30 seconds. No credit card required.',
  },
  {
    step: 2,
    title: 'Add Your Tenants',
    description: 'Import or manually add tenant information and property details.',
  },
  {
    step: 3,
    title: 'Start Managing',
    description: 'Track payments, send reminders, and stay organized effortlessly.',
  },
];

const faqs = [
  {
    question: 'How does the free plan work?',
    answer: 'Our free plan allows you to manage up to 5 tenants with full access to core features including payment tracking, automated reminders, and document storage. Perfect for small landlords getting started.',
  },
  {
    question: 'Can I upgrade or downgrade my plan anytime?',
    answer: 'Yes! You can upgrade or downgrade your plan at any time. Changes take effect immediately, and we\'ll prorate any charges or credits.',
  },
  {
    question: 'Is my data secure?',
    answer: 'Absolutely. We use bank-level encryption (SSL/TLS) for all data transmission. Your documents are stored securely on Cloudinary\'s servers, and we perform regular backups.',
  },
  {
    question: 'Do my tenants need an account?',
    answer: 'No! Your tenants don\'t need to create an account. They\'ll receive professional receipts and reminders via email.',
  },
];
</script>

<template>
  <div class="min-h-screen bg-background">
    <Head>
      <!-- Primary Meta Tags -->
      <title>TenantBox - Modern Rental Property Management Software | Simplify Tenant Management</title>
      <meta name="title" content="TenantBox - Modern Rental Property Management Software" />
      <meta name="description" content="Simplify your rental property management with TenantBox. Track rent payments, manage tenants, automate reminders, and get real-time financial insights. Free trial for up to 5 tenants." />
      <meta name="keywords" content="rental management software, tenant management, property management, rent tracking, landlord software, rental property software, tenant portal, rent collection" />
      <meta name="author" content="TenantBox" />
      <meta name="robots" content="index, follow" />
      <meta name="language" content="English" />
      <meta name="revisit-after" content="7 days" />
      
      <!-- Canonical URL -->
      <link rel="canonical" href="https://tenantbox.site" />
      
      <!-- Open Graph / Facebook -->
      <meta property="og:type" content="website" />
      <meta property="og:url" content="https://tenantbox.site" />
      <meta property="og:title" content="TenantBox - Modern Rental Property Management Software" />
      <meta property="og:description" content="Simplify your rental property management with TenantBox. Track rent payments, manage tenants, and automate reminders. Free trial available." />
      <meta property="og:image" content="https://tenantbox.site/images/seo/og-image.jpg" />
      <meta property="og:image:width" content="1200" />
      <meta property="og:image:height" content="630" />
      <meta property="og:site_name" content="TenantBox" />
      <meta property="og:locale" content="en_US" />
      
      <!-- Twitter Card -->
      <meta name="twitter:card" content="summary_large_image" />
      <meta name="twitter:url" content="https://tenantbox.site" />
      <meta name="twitter:title" content="TenantBox - Modern Rental Property Management Software" />
      <meta name="twitter:description" content="Simplify your rental property management with TenantBox. Track rent payments, manage tenants, and automate reminders." />
      <meta name="twitter:image" content="https://tenantbox.site/images/seo/og-image.jpg" />
      
      <!-- Additional Meta Tags -->
      <meta name="theme-color" content="#2563eb" />
      <meta name="msapplication-TileColor" content="#2563eb" />
    </Head>

    <!-- Navigation -->
    <nav class="sticky top-0 z-50 border-b border-border bg-white/80 backdrop-blur-sm">
      <div class="container flex h-16 items-center justify-between">
        <div class="flex items-center gap-2">
          <img src="/images/logo/logo.png" alt="TenantBox Logo" class="h-8 w-auto sm:h-9" />
          <span class="text-lg sm:text-xl font-bold text-foreground">TenantBox</span>
        </div>

        <div class="flex items-center gap-2 sm:gap-4">
          <Link
            v-if="canLogin"
            href="/login"
            class="text-xs sm:text-sm font-medium text-muted-foreground transition-colors hover:text-primary"
          >
            Log in
          </Link>
          <Link v-if="canRegister" href="/register">
            <Button size="sm" class="gap-1 sm:gap-2 text-xs sm:text-sm px-3 sm:px-4 py-2 sm:py-2.5">
              <span class="hidden sm:inline">Get Started Free</span>
              <span class="sm:hidden">Sign Up</span>
              <ArrowRight class="h-3 w-3 sm:h-4 sm:w-4" />
            </Button>
          </Link>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative overflow-hidden py-20 sm:py-32">
      <div class="absolute inset-0 -z-10">
        <div class="absolute inset-0 bg-gradient-to-br from-primary/10 via-blue-500/5 to-background animate-gradient"></div>
      </div>
      
      <div class="container">
        <div class="mx-auto max-w-3xl text-center">
          <!-- Trust Indicators -->
          <div class="flex items-center justify-center gap-6 mb-6 flex-wrap">
            <div class="flex items-center gap-2">
              <div class="flex">
                <Star class="h-4 w-4 text-yellow-400 fill-yellow-400" />
                <Star class="h-4 w-4 text-yellow-400 fill-yellow-400" />
                <Star class="h-4 w-4 text-yellow-400 fill-yellow-400" />
                <Star class="h-4 w-4 text-yellow-400 fill-yellow-400" />
                <Star class="h-4 w-4 text-yellow-400 fill-yellow-400" />
              </div>
              <span class="text-sm font-medium text-muted-foreground">4.9/5 Rating</span>
            </div>
            <div class="flex items-center gap-2">
              <Users class="h-4 w-4 text-primary" />
              <span class="text-sm font-medium text-muted-foreground">Trusted by 1,000+ Landlords</span>
            </div>
          </div>
          
          <h1 class="mb-6 text-4xl font-bold tracking-tight text-foreground sm:text-6xl">
            Manage Your Rentals with
            <span class="bg-gradient-to-r from-primary to-blue-600 bg-clip-text text-transparent">
              Confidence & Ease
            </span>
          </h1>
          <p class="mb-8 text-lg text-muted-foreground sm:text-xl">
            Stop chasing rent payments and losing track of tenants. TenantBox automates your rental management so you can focus on growing your property portfolio.
          </p>
          <div class="flex flex-col gap-4 sm:flex-row sm:justify-center">
            <Link v-if="canRegister" href="/register">
              <Button size="lg" class="gap-2 text-lg px-8 py-6 shadow-lg shadow-primary/25 hover:shadow-xl hover:shadow-primary/30 transition-all">
                Start Free Trial
                <ArrowRight class="h-5 w-5" />
              </Button>
            </Link>
            <Button size="lg" variant="outline" class="text-lg px-8 py-6 hover:bg-muted transition-all">
              Watch Demo
            </Button>
          </div>
          <p class="mt-4 text-sm text-muted-foreground">
            ✨ No credit card required • 🎉 Free forever for up to 5 tenants
          </p>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-muted/30">
      <div class="container">
        <div class="mb-12 text-center">
          <h2 class="mb-4 text-3xl font-bold text-foreground sm:text-4xl">
            Everything You Need to Manage Rentals
          </h2>
          <p class="text-lg text-muted-foreground">
            Powerful features designed specifically for landlords
          </p>
        </div>

        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
          <div
            v-for="feature in features"
            :key="feature.title"
            class="group rounded-lg border border-border bg-card p-6 transition-all duration-300 hover:border-primary hover:shadow-xl hover:scale-105 hover:-translate-y-1"
          >
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary transition-colors group-hover:bg-primary group-hover:text-primary-foreground">
              <component :is="feature.icon" class="h-6 w-6" />
            </div>
            <h3 class="mb-2 text-xl font-semibold text-foreground">
              {{ feature.title }}
            </h3>
            <p class="text-muted-foreground">
              {{ feature.description }}
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-20 bg-background">
      <div class="container">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-foreground sm:text-4xl mb-4">
            How TenantBox Works
          </h2>
          <p class="text-lg text-muted-foreground">
            Get started in minutes, not hours
          </p>
        </div>
        
        <div class="grid gap-8 md:grid-cols-3 max-w-4xl mx-auto">
          <div
            v-for="item in howItWorks"
            :key="item.step"
            class="text-center group"
          >
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-primary/10 group-hover:bg-primary transition-all duration-300">
              <span class="text-2xl font-bold text-primary group-hover:text-primary-foreground transition-colors">{{ item.step }}</span>
            </div>
            <h3 class="text-xl font-semibold mb-2 text-foreground">{{ item.title }}</h3>
            <p class="text-muted-foreground">{{ item.description }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-20 bg-muted/30">
      <div class="container">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-foreground sm:text-4xl mb-4">
            What Landlords Say About Us
          </h2>
          <p class="text-lg text-muted-foreground">
            Join thousands of satisfied property managers
          </p>
        </div>
        
        <div class="grid gap-8 md:grid-cols-3 max-w-6xl mx-auto">
          <div
            v-for="testimonial in testimonials"
            :key="testimonial.name"
            class="bg-card border border-border rounded-lg p-6 hover:shadow-lg transition-all duration-300 hover:-translate-y-1"
          >
            <div class="flex items-center gap-1 mb-4">
              <Star v-for="i in testimonial.rating" :key="i" class="h-4 w-4 text-yellow-400 fill-yellow-400" />
            </div>
            <p class="text-muted-foreground mb-6 italic">
              "{{ testimonial.content }}"
            </p>
            <div class="flex items-center gap-3">
              <div class="h-10 w-10 rounded-full bg-primary/10 flex items-center justify-center">
                <span class="font-bold text-primary text-sm">{{ testimonial.initials }}</span>
              </div>
              <div>
                <p class="font-medium text-foreground">{{ testimonial.name }}</p>
                <p class="text-sm text-muted-foreground">{{ testimonial.role }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Benefits Section -->
    <section class="py-20">
      <div class="container">
        <div class="grid gap-12 lg:grid-cols-2 lg:gap-16">
          <div>
            <h2 class="mb-6 text-3xl font-bold text-foreground sm:text-4xl">
              Why Landlords Love TenantBox
            </h2>
            <p class="mb-8 text-lg text-muted-foreground">
              Join thousands of landlords who have simplified their rental management
              and saved countless hours every month.
            </p>
            <div class="space-y-4">
              <div
                v-for="benefit in benefits"
                :key="benefit"
                class="flex items-start gap-3"
              >
                <CheckCircle2 class="h-6 w-6 flex-shrink-0 text-success" />
                <p class="text-foreground">{{ benefit }}</p>
              </div>
            </div>
          </div>

          <div class="rounded-2xl border border-border bg-gradient-to-br from-primary/5 to-background p-8">
            <div class="mb-6">
              <h3 class="mb-2 text-2xl font-bold text-foreground">Ready to get started?</h3>
              <p class="text-muted-foreground">
                Create your free account and start managing your rentals today.
              </p>
            </div>
            
            <div class="space-y-4">
              <div class="flex items-center gap-3 rounded-lg bg-background p-4">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-primary-foreground font-bold">
                  1
                </div>
                <p class="text-foreground">Sign up in 30 seconds</p>
              </div>
              <div class="flex items-center gap-3 rounded-lg bg-background p-4">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-primary-foreground font-bold">
                  2
                </div>
                <p class="text-foreground">Add your tenants and properties</p>
              </div>
              <div class="flex items-center gap-3 rounded-lg bg-background p-4">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-primary-foreground font-bold">
                  3
                </div>
                <p class="text-foreground">Start tracking payments instantly</p>
              </div>
            </div>

            <Link v-if="canRegister" href="/register" class="mt-6 block">
              <Button size="lg" class="w-full gap-2 text-lg">
                Create Free Account
                <ArrowRight class="h-5 w-5" />
              </Button>
            </Link>
          </div>
        </div>
      </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 bg-background">
      <div class="container max-w-3xl">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-foreground sm:text-4xl mb-4">
            Frequently Asked Questions
          </h2>
          <p class="text-lg text-muted-foreground">
            Everything you need to know
          </p>
        </div>
        
        <div class="space-y-4">
          <details
            v-for="faq in faqs"
            :key="faq.question"
            class="group bg-card border border-border rounded-lg p-6 hover:border-primary transition-colors"
          >
            <summary class="font-semibold cursor-pointer flex items-center justify-between text-foreground">
              {{ faq.question }}
              <ChevronDown class="h-5 w-5 transition-transform group-open:rotate-180 text-muted-foreground" />
            </summary>
            <p class="mt-4 text-muted-foreground leading-relaxed">
              {{ faq.answer }}
            </p>
          </details>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-primary text-primary-foreground">
      <div class="container text-center">
        <h2 class="mb-4 text-3xl font-bold sm:text-4xl">
          Start Managing Your Rentals Better Today
        </h2>
        <p class="mb-8 text-lg opacity-90">
          Join landlords who trust TenantBox to manage their properties
        </p>
        <Link v-if="canRegister" href="/register">
          <Button size="lg" variant="secondary" class="gap-2 text-lg px-8 py-6">
            Get Started Free
            <ArrowRight class="h-5 w-5" />
          </Button>
        </Link>
      </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-border bg-muted/30 py-12">
      <div class="container">
        <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">
          <div class="flex items-center gap-2">
            <img src="/images/logo/logo.png" alt="TenantBox Logo" class="h-8 w-auto" />
            <span class="font-bold text-foreground">TenantBox</span>
          </div>
          
          <!-- Legal Links -->
          <div class="flex flex-wrap items-center justify-center gap-4 text-sm">
            <a href="/privacy" class="text-muted-foreground hover:text-primary transition-colors">
              Privacy Policy
            </a>
            <span class="text-muted-foreground">•</span>
            <a href="/terms" class="text-muted-foreground hover:text-primary transition-colors">
              Terms of Service
            </a>
            <span class="text-muted-foreground">•</span>
            <a href="/refund" class="text-muted-foreground hover:text-primary transition-colors">
              Refund Policy
            </a>
          </div>
          
          <p class="text-sm text-muted-foreground">
            © 2025 TenantBox. All rights reserved.
          </p>
        </div>
      </div>
    </footer>
  </div>
</template>

<style scoped>
@keyframes gradient {
  0%, 100% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
}

.animate-gradient {
  background-size: 200% 200%;
  animation: gradient 15s ease infinite;
}
</style>
