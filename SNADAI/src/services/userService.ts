import { User } from "../types/user";
import { apiClient } from "./apiClient";

export const userService = {
  getAll: async (): Promise<User[]> => {
    return apiClient.get<User[]>("/users");
  },
  // ...getById, update, delete...
};
