<template>
  <div class="p-4">
    <h2 class="text-xl font-bold mb-4">Route Test</h2>
    <button @click="testRoute" class="px-4 py-2 bg-blue-500 text-white rounded">
      Test Route
    </button>
    <pre class="mt-4 p-4 bg-gray-100 rounded">{{ output }}</pre>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const output = ref('');

const testRoute = () => {
  try {
    const routeName = 'tenants.documents.upload';
    const tenantId = 2;
    
    // Check if route function exists
    if (typeof route === 'undefined') {
      output.value = 'ERROR: route() function not found!\nZiggy might not be loaded.';
      return;
    }
    
    // Try to generate route
    const url = route(routeName, tenantId);
    output.value = `SUCCESS!\nRoute Name: ${routeName}\nGenerated URL: ${url}`;
    
  } catch (error) {
    output.value = `ERROR: ${error.message}\n\nRoute might not exist in Ziggy routes.`;
  }
};
</script>
