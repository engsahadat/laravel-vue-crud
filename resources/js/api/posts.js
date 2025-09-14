import axios from 'axios';

const client = axios.create({
  baseURL: '/api'
});

export async function listPosts(page = 1) {
  const { data } = await client.get('/posts', { params: { page } });
  if (data.status === 'success') {
    return {
      items: data.data || [],
      meta: data.meta || {}
    };
  }
  throw new Error(data.message || 'Failed to load posts');
}

export async function createPost(payload) {
  const { data } = await client.post('/posts', payload);
  return data;
}

export async function updatePost(id, payload) {
  const { data } = await client.put(`/posts/${id}`, payload);
  return data;
}

export async function deletePost(id) {
  const { data } = await client.delete(`/posts/${id}`);
  return data;
}
