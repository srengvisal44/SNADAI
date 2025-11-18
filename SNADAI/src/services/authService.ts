import { User } from "../types/user";
import { apiClient } from "./apiClient";

export const authService = {
  login: async (email: string, password: string): Promise<User> => {
    // mock login
    return apiClient.post<User>("/login", { email, password });
  },
  // ...signup, logout...
};
