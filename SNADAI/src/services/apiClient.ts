export const apiClient = {
  get: async <T>(url: string): Promise<T> => {
    // mock fetch
    return new Promise((resolve) => setTimeout(() => resolve({} as T), 300));
  },
  post: async <T>(url: string, data: any): Promise<T> => {
    return new Promise((resolve) => setTimeout(() => resolve({} as T), 300));
  },
  // ...put, delete, etc...
};
