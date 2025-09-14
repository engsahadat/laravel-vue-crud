import { reactive } from 'vue';

const state = reactive({
  items: []
});

let counter = 0;

export function useToasts() {
  function push(message, type = 'success', timeout = 3000) {
    const id = ++counter;
    state.items.push({ id, message, type });
    if (timeout) {
      setTimeout(() => remove(id), timeout);
    }
  }
  function remove(id) {
    const idx = state.items.findIndex(t => t.id === id);
    if (idx !== -1) state.items.splice(idx, 1);
  }
  return { state, push, remove };
}
