<script setup>
import { computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import Header from '@/Components/Header.vue';
import Avatar from '@/Components/ui/avatar.vue';
import AvatarFallback from '@/Components/ui/avatar-fallback.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';

const props = defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
    auth: Object,
});

const user = props.auth?.user || { name: 'Landlord', initials: 'LL' };

const getInitials = (name) => {
    if (!name) return 'LL';
    const words = name.split(' ');
    if (words.length >= 2) {
        return (words[0][0] + words[1][0]).toUpperCase();
    }
    return name.substring(0, 2).toUpperCase();
};

const userInitials = computed(() => getInitials(user.name));
</script>

<template>
    <div class="min-h-screen bg-background">
        <Head title="Profile" />
        <Header :user="user" />
        
        <main class="container py-8">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-foreground">Profile Settings</h1>
                <p class="text-muted-foreground">
                    Manage your account information and preferences
                </p>
            </div>

            <!-- Profile Forms -->
            <div class="mx-auto max-w-7xl space-y-6">
                <!-- Profile Avatar Card -->
                <div class="bg-white p-6 shadow sm:rounded-lg dark:bg-gray-800">
                    <div class="flex items-center gap-6">
                        <Avatar class="h-24 w-24">
                            <AvatarFallback class="bg-primary/10 text-primary text-3xl font-semibold">
                                {{ userInitials }}
                            </AvatarFallback>
                        </Avatar>
                        <div>
                            <h2 class="text-2xl font-bold text-foreground">{{ user.name }}</h2>
                            <p class="text-sm text-muted-foreground">{{ user.email }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:bg-gray-800">
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                        class="max-w-xl"
                    />
                </div>

                <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:bg-gray-800">
                    <UpdatePasswordForm class="max-w-xl" />
                </div>

                <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:bg-gray-800">
                    <DeleteUserForm class="max-w-xl" />
                </div>
            </div>
        </main>
    </div>
</template>
