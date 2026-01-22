<script setup>
import { computed } from 'vue';
import { Download, Printer, CheckCircle2, Building2, Share2 } from 'lucide-vue-next';
import Card from '@/Components/ui/card.vue';
import CardContent from '@/Components/ui/card-content.vue';
import CardHeader from '@/Components/ui/card-header.vue';
import CardTitle from '@/Components/ui/card-title.vue';
import Button from '@/Components/ui/button.vue';
import Badge from '@/Components/ui/badge.vue';

const props = defineProps({
  payment: {
    type: Object,
    required: true,
  }
});

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
  }).format(amount);
};

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  });
};

const rentMonthName = computed(() => {
  return new Date(props.payment.rent_month).toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
});

const handlePrint = () => {
  window.print();
};

const handleDownload = () => {
  // Create a more descriptive filename
  const tenant = props.payment.tenant?.name?.replace(/\s+/g, '_') || 'Tenant';
  const date = new Date(props.payment.payment_date).toISOString().split('T')[0];
  const filename = `Receipt_${tenant}_${date}.pdf`;
  
  // Set document title for PDF filename
  const originalTitle = document.title;
  document.title = filename.replace('.pdf', '');
  
  // Trigger print dialog (user can save as PDF)
  window.print();
  
  // Restore original title after a short delay
  setTimeout(() => {
    document.title = originalTitle;
  }, 1000);
};

const handleWhatsAppShare = () => {
  if (!props.payment.pdf_url) {
    alert('PDF receipt is being generated. Please try again in a moment.');
    return;
  }
  
  const tenantPhone = props.payment.tenant?.phone || '';
  const tenantName = props.payment.tenant?.name || 'Tenant';
  const amount = new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
  }).format(props.payment.amount);
  
  const message = `Hi ${tenantName},\n\nYour rent receipt for ${rentMonthName.value} is ready!\n\nAmount Paid: ${amount}\nReceipt Number: #${props.payment.receipt_number}\n\nDownload Receipt: ${props.payment.pdf_url}\n\nThank you for your payment!`;
  
  // WhatsApp Web API
  const whatsappUrl = tenantPhone 
    ? `https://wa.me/${tenantPhone.replace(/[^0-9]/g, '')}?text=${encodeURIComponent(message)}`
    : `https://wa.me/?text=${encodeURIComponent(message)}`;
  
  window.open(whatsappUrl, '_blank');
};
</script>

<template>
  <Card class="w-full bg-card shadow-lg overflow-hidden print:shadow-none print:border-none">
    <div class="h-2 bg-primary w-full"></div>

    <CardHeader class="text-center pb-2">
      <div class="flex justify-center mb-2">
        <div class="h-10 w-10 bg-primary/10 rounded-full flex items-center justify-center">
          <Building2 class="h-5 w-5 text-primary" />
        </div>
      </div>
      <CardTitle class="text-lg font-bold uppercase tracking-wider text-foreground">Rent Receipt</CardTitle>
      <p class="text-xs font-mono text-muted-foreground">
        #{{ payment.receipt_number || 'PENDING' }}
      </p>
    </CardHeader>

    <CardContent class="space-y-4">
      <div class="flex flex-col items-center justify-center space-y-2 py-3 bg-muted/50 rounded-lg border border-border border-dashed">
        <span class="text-xs text-muted-foreground uppercase tracking-wide">Amount Paid</span>
        <span class="text-3xl font-bold text-foreground">{{ formatCurrency(payment.amount) }}</span>
        <Badge variant="outline" class="bg-success/10 text-success border-success/20 gap-1 px-2 py-0.5 mt-1">
          <CheckCircle2 class="h-3 w-3" />
          Paid Successfully
        </Badge>
      </div>

      <div class="space-y-3 text-sm">
        <div class="flex justify-between">
          <span class="text-muted-foreground">Tenant Name</span>
          <span class="font-medium text-foreground">{{ payment.tenant?.name || 'N/A' }}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-muted-foreground">Unit / Property</span>
          <span class="font-medium text-foreground">Unit {{ payment.tenant?.property_unit || 'N/A' }}</span>
        </div>
        
        <div class="border-t border-border my-2"></div>
        
        <div class="flex justify-between">
          <span class="text-muted-foreground">Payment Date</span>
          <span class="font-medium text-foreground">{{ formatDate(payment.payment_date) }}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-muted-foreground">Rent Month</span>
          <span class="font-medium text-foreground">{{ rentMonthName }}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-muted-foreground">Payment Method</span>
          <span class="font-medium text-foreground capitalize">{{ payment.payment_method || 'Cash' }}</span>
        </div>
      </div>

      <div class="bg-muted/50 p-4 rounded-lg space-y-2">
        <div class="flex justify-between text-xs text-muted-foreground">
          <span>Subtotal</span>
          <span>{{ formatCurrency(payment.amount) }}</span>
        </div>
        <div class="flex justify-between text-xs text-muted-foreground">
          <span>Tax / Fees</span>
          <span>$0.00</span>
        </div>
        <div class="border-t border-border"></div>
        <div class="flex justify-between font-bold text-base text-foreground pt-1">
          <span>Total Paid</span>
          <span>{{ formatCurrency(payment.amount) }}</span>
        </div>
      </div>
    </CardContent>

    <div class="flex flex-col gap-2 bg-muted/30 p-4 border-t border-dashed">
      <div class="flex w-full gap-2 print:hidden">
        <Button variant="outline" class="flex-1" @click="handlePrint">
          <Printer class="mr-2 h-4 w-4" /> Print
        </Button>
        <Button variant="outline" class="flex-1" @click="handleDownload">
          <Download class="mr-2 h-4 w-4" /> Download
        </Button>
        <Button 
          class="flex-1 bg-green-600 hover:bg-green-700" 
          @click="handleWhatsAppShare"
          :disabled="!payment.pdf_url"
        >
          <Share2 class="mr-2 h-4 w-4" /> WhatsApp
        </Button>
      </div>
      <p class="text-center text-[10px] text-muted-foreground mt-2">
        Thank you for your payment. This is a computer-generated receipt.
      </p>
    </div>
  </Card>
</template>

<style scoped>
@media print {
  .print\:hidden { 
    display: none !important; 
  }
  .print\:shadow-none { 
    box-shadow: none !important; 
  }
  .print\:border-none { 
    border: none !important; 
  }
}

/* Additional print styles for better PDF output */
@media print {
  * {
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
  }
  
  @page {
    margin: 0.5in;
    size: letter;
  }
  
  body {
    background: white !important;
  }
}
</style>
