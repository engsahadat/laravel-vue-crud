<template>
  <main class="p-6 max-w-5xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Posts CRUD</h1>
    <section class="grid md:grid-cols-3 gap-6">
      <div class="md:col-span-1">
        <post-form :editing="editingPost" @saved="handleSaved" @cancel-edit="cancelEdit" />
      </div>
      <div class="md:col-span-2">
        <posts-list
          :posts="posts"
          :loading="loading"
          :pagination="pagination"
          @edit="startEdit"
          @delete="deletePost"
          @page="changePage"
        />
      </div>
    </section>
    <Toasts />
  </main>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import PostsList from './PostsList.vue';
import PostForm from './PostForm.vue';
import Toasts from './Toasts.vue';
import { useToasts } from '../composables/useToasts';
import { listPosts, createPost, updatePost, deletePost as apiDelete } from '../api/posts';

const posts = ref([]);
const loading = ref(false);
const editingPost = ref(null);
const pagination = reactive({ current_page: 1, last_page: 1, per_page: 10 });
const { push } = useToasts();

async function load(page = 1) {
  loading.value = true;
  try {
    const { items, meta } = await listPosts(page);
    posts.value = items;
    pagination.current_page = meta.current_page || 1;
    pagination.last_page = meta.last_page || 1;
    pagination.per_page = meta.per_page || items.length || pagination.per_page;
  } finally {
    loading.value = false;
  }
}

function startEdit(post) {
  editingPost.value = { ...post };
}

function cancelEdit() {
  editingPost.value = null;
}

async function handleSaved(payload) {
  if (payload.id) {
    await updatePost(payload.id, payload);
    push('Post updated');
  } else {
    await createPost(payload);
    push('Post created');
  }
  editingPost.value = null;
  await load(pagination.current_page);
}

async function deletePost(post) {
  if (!confirm('Delete this post?')) return;
  await apiDelete(post.id);
  push('Post deleted');
  await load(pagination.current_page);
}

async function changePage(page) {
  await load(page);
}

onMounted(() => load());
</script>
