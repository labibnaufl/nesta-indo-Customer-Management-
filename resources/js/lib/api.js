export class ApiError extends Error {
  constructor(status, payload) {
    super(payload?.message ?? `Request failed (${status})`);
    this.status = status;
    this.errors = payload?.errors ?? {};
    this.payload = payload;
  }
}

async function request(path, options = {}) {
  const res = await fetch(`/api${path}`, {
    headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
    ...options,
  });
  const payload = await res.json().catch(() => ({}));
  if (!res.ok) throw new ApiError(res.status, payload);
  return payload;
}

export const customersApi = {
  list: ({ page = 1, perPage = 10, search = '', address = 'all', sort = 'latest' } = {}) => {
    const params = new URLSearchParams({ page, per_page: perPage });
    if (search) params.set('search', search);
    if (address && address !== 'all') params.set('address', address);
    if (sort) params.set('sort', sort);
    return request(`/customers?${params.toString()}`);
  },
  get: (id) => request(`/customers/${id}`).then((json) => json.data),
  create: (data) =>
    request('/customers', { method: 'POST', body: JSON.stringify(data) }),
  update: (id, data) =>
    request(`/customers/${id}`, { method: 'PUT', body: JSON.stringify(data) }),
  remove: (id) => request(`/customers/${id}`, { method: 'DELETE' }),
};
