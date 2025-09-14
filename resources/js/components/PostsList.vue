<template>
  <div>
    <div class="flex justify-between items-center mb-2">
      <h2 class="text-xl font-semibold">Posts</h2>
      <span v-if="loading" class="text-sm text-gray-500">Loading...</span>
    </div>
    <table class="w-full text-sm border">
      <thead class="bg-gray-100">
        <tr>
          <th class="p-2 border">Sl.</th>
          <th class="p-2 border">Title</th>
          <th class="p-2 border">Published</th>
          <th class="p-2 border">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(p,idx) in posts" :key="p.id" class="hover:bg-gray-50">
          <td class="p-2 border">{{ serial(idx) }}</td>
            <td class="p-2 border">{{ p.title }}</td>
            <td class="p-2 border">
              <span :class="p.published ? 'text-green-600' : 'text-gray-400'">{{ p.published ? 'Yes' : 'No' }}</span>
            </td>
            <td class="p-2 border space-x-2">
              <button class="px-2 py-1 text-xs bg-blue-600 text-white rounded" @click="$emit('edit', p)">Edit</button>
              <button class="px-2 py-1 text-xs bg-red-600 text-white rounded" @click="$emit('delete', p)">Delete</button>
            </td>
        </tr>
        <tr v-if="!loading && posts.length === 0">
          <td colspan="4" class="p-4 text-center text-gray-500">No posts yet.</td>
        </tr>
      </tbody>
    </table>
    <div class="flex gap-2 mt-3" v-if="pagination.last_page > 1">
      <button
        v-for="n in pagination.last_page"
        :key="n"
        @click="$emit('page', n)"
        :class="['px-3 py-1 rounded border', n === pagination.current_page ? 'bg-blue-600 text-white' : 'bg-white']"
      >
        {{ n }}
      </button>
    </div>
  </div>
</template>
<script setup>
const props = defineProps({
  posts: { type: Array, required: true },
  loading: { type: Boolean, default: false },
  pagination: { type: Object, required: true }
});

function serial(idx) {
  const page = Number(props.pagination.current_page) || 1;
  const per = Number(props.pagination.per_page) || props.posts.length || 1;
  return (page - 1) * per + idx + 1;
}
</script>
