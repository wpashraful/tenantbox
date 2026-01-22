<script setup>
import { ref } from 'vue';
import { Building2, ChevronDown, LogOut, Settings, User } from 'lucide-vue-next';
import { Link } from '@inertiajs/vue3';
import DropdownMenu from '@/Components/ui/dropdown-menu.vue';
import DropdownMenuContent from '@/Components/ui/dropdown-menu-content.vue';
import DropdownMenuItem from '@/Components/ui/dropdown-menu-item.vue';
import DropdownMenuSeparator from '@/Components/ui/dropdown-menu-separator.vue';
import DropdownMenuTrigger from '@/Components/ui/dropdown-menu-trigger.vue';
import Avatar from '@/Components/ui/avatar.vue';
import AvatarFallback from '@/Components/ui/avatar-fallback.vue';

defineProps({
  user: {
    type: Object,
    default: () => ({ name: 'Jane Landlord', initials: 'JL' })
  }
});

const isOpen = ref(false);
</script>

<template>
  <header class="sticky top-0 z-50 border-b border-border bg-white">
    <div class="container flex h-16 items-center justify-between">
      <Link href="/" class="flex items-center gap-2">
        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary">
          <Building2 class="h-5 w-5 text-primary-foreground" />
        </div>
        <span class="text-xl font-semibold text-foreground">TenantBook</span>
      </Link>

      <DropdownMenu v-model:open="isOpen">
        <DropdownMenuTrigger class="flex items-center gap-2 rounded-lg px-3 py-2 transition-colors hover:bg-muted focus:outline-none">
          <Avatar class="h-8 w-8">
            <AvatarFallback class="bg-primary/10 text-primary text-sm font-medium">
              {{ user.initials }}
            </AvatarFallback>
          </Avatar>
          <span class="hidden text-sm font-medium text-foreground sm:inline">
            {{ user.name }}
          </span>
          <ChevronDown class="h-4 w-4 text-muted-foreground" />
        </DropdownMenuTrigger>
        <DropdownMenuContent align="end" class="w-48">
          <DropdownMenuItem as-child>
            <Link href="/profile" class="flex w-full cursor-pointer items-center" @click="isOpen = false">
              <User class="mr-2 h-4 w-4" />
              Profile
            </Link>
          </DropdownMenuItem>
          <DropdownMenuItem as-child>
            <Link href="/settings" class="flex w-full cursor-pointer items-center" @click="isOpen = false">
              <Settings class="mr-2 h-4 w-4" />
              Settings
            </Link>
          </DropdownMenuItem>
          <DropdownMenuSeparator />
          <DropdownMenuItem as-child>
            <Link href="/logout" method="post" as="button" class="flex w-full cursor-pointer items-center text-destructive focus:text-destructive" @click="isOpen = false">
              <LogOut class="mr-2 h-4 w-4" />
              Log out
            </Link>
          </DropdownMenuItem>
        </DropdownMenuContent>
      </DropdownMenu>
    </div>
  </header>
</template>
