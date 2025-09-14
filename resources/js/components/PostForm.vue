<template>
  <div class="border rounded p-4 bg-white shadow-sm">
    <h2 class="font-semibold mb-3" v-text="form.id ? 'Edit Post' : 'New Post'" />
    <form @submit.prevent="submit">
      <div class="mb-3">
        <label class="block text-sm font-medium mb-1">Title *</label>
        <input v-model="form.title" type="text" class="w-full border rounded px-3 py-2" required />
      </div>
      <div class="mb-3">
        <label class="block text-sm font-medium mb-1">Body</label>
        <textarea v-model="form.body" rows="4" class="w-full border rounded px-3 py-2" />
      </div>
      <div class="mb-3 flex items-center gap-2">
        <input id="published" type="checkbox" v-model="form.published" />
        <label for="published" class="text-sm">Published</label>
      </div>
      <div class="flex gap-2">
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded text-sm" :disabled="submitting">
          {{ submitting ? 'Saving...' : (form.id ? 'Update' : 'Create') }}
        </button>
        <button v-if="form.id" type="button" class="bg-gray-500 text-white px-3 py-2 rounded text-sm" @click="cancel">Cancel</button>
        <button v-else type="button" class="bg-yellow-600 text-white px-3 py-2 rounded text-sm" @click="resetForm">Reset</button>
      </div>
      <p v-if="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
    </form>
  </div>
</template>
<script setup>
import { reactive, watch, ref } from 'vue';

const props = defineProps({
  editing: { type: Object, default: null }
});
const emit = defineEmits(['saved', 'cancel-edit']);

const form = reactive({ id: null, title: '', body: '', published: false });
const submitting = ref(false);
const error = ref('');

watch(() => props.editing, (val) => {
  if (val) {
    Object.assign(form, { id: val.id, title: val.title, body: val.body, published: val.published });
  } else {
    resetForm();
  }
});

function resetForm() {
  Object.assign(form, { id: null, title: '', body: '', published: false });
  error.value = '';
}

async function submit() {
  submitting.value = true;
  error.value = '';
  try {
    if (!form.title.trim()) {
      error.value = 'Title is required';
      return;
    }
    await emit('saved', { ...form });
    resetForm();
  } catch (e) {
    error.value = 'Failed to save';
  } finally {
    submitting.value = false;
  }
}

function cancel() {
  emit('cancel-edit');
}
</script>
