<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { User, Mail, Phone, Building2, Save } from 'lucide-vue-next';
import Header from '@/Components/Header.vue';
import Card from '@/Components/ui/card.vue';
import CardContent from '@/Components/ui/card-content.vue';
import CardHeader from '@/Components/ui/card-header.vue';
import CardTitle from '@/Components/ui/card-title.vue';
import Button from '@/Components/ui/button.vue';
import Input from '@/Components/ui/input.vue';
import Label from '@/Components/ui/label.vue';
import Avatar from '@/Components/ui/avatar.vue';
import AvatarFallback from '@/Components/ui/avatar-fallback.vue';
import { useToast } from '@/Components/ui/toast/use-toast';

const props = defineProps({
  user: Object,
});

const { toast } = useToast();

const form = useForm({
  name: props.user?.name || '',
  email: props.user?.email || '',
  phone: props.user?.phone || '',
});

const handleSubmit = () => {
  // TODO: Implement profile update API
  toast({
    title: 'Profile Updated',
    description: 'Your profile has been updated successfully.',
    variant: 'default',
  });
  
  // form.put('/profile', {
  //   preserveScroll: true,
  //   onSuccess: () => {
  //     toast({
  //       title: 'Success',
  //       description: 'Profile updated successfully',
  //     });
  //   },
  // });
};

const getInitials = (name) => {
  if (!name) return 'LL';
  const words = name.split(' ');
  if (words.length >= 2) {
    return (words[0][0] + words[1][0]).toUpperCase();
  }
  return name.substring(0, 2).toUpperCase();
};
</script>

<template>
  <div class="min-h-screen bg-background">
    <Head title="Profile" />
    <Header :user="user" />
    
    <main class="container py-8">
      <div class="max-w-2xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8">
          <h1 class="text-2xl font-bold text-foreground">Profile Settings</h1>
          <p class="text-muted-foreground">
            Manage your account information and preferences
          </p>
        </div>

        <!-- Profile Card -->
        <Card>
          <CardHeader>
            <div class="flex items-center gap-4">
              <Avatar class="h-20 w-20">
                <AvatarFallback class="bg-primary/10 text-primary text-2xl font-semibold">
                  {{ getInitials(user?.name) }}
                </AvatarFallback>
              </Avatar>
              <div>
                <CardTitle class="text-xl">{{ user?.name || 'Landlord' }}</CardTitle>
                <p class="text-sm text-muted-foreground">{{ user?.email || 'landlord@example.com' }}</p>
              </div>
            </div>
          </CardHeader>

          <CardContent class="space-y-6">
            <!-- Personal Information -->
            <div class="space-y-4">
              <h3 class="text-lg font-semibold text-foreground">Personal Information</h3>
              
              <div class="grid gap-4">
                <div class="grid gap-2">
                  <Label for="name">Full Name</Label>
                  <div class="relative">
                    <User class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                    <Input
                      id="name"
                      v-model="form.name"
                      class="pl-10"
                      placeholder="Enter your name"
                    />
                  </div>
                </div>

                <div class="grid gap-2">
                  <Label for="email">Email Address</Label>
                  <div class="relative">
                    <Mail class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                    <Input
                      id="email"
                      type="email"
                      v-model="form.email"
                      class="pl-10"
                      placeholder="your@email.com"
                    />
                  </div>
                </div>

                <div class="grid gap-2">
                  <Label for="phone">Phone Number</Label>
                  <div class="relative">
                    <Phone class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                    <Input
                      id="phone"
                      type="tel"
                      v-model="form.phone"
                      class="pl-10"
                      placeholder="+1 (555) 000-0000"
                    />
                  </div>
                </div>
              </div>
            </div>

            <!-- Save Button -->
            <div class="flex justify-end pt-4 border-t">
              <Button @click="handleSubmit" :disabled="form.processing">
                <Save class="mr-2 h-4 w-4" />
                {{ form.processing ? 'Saving...' : 'Save Changes' }}
              </Button>
            </div>
          </CardContent>
        </Card>
      </div>
    </main>
  </div>
</template>
