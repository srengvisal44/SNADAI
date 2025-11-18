import { Order } from "../types/order";
import { apiClient } from "./apiClient";

export const orderService = {
  getAll: async (): Promise<Order[]> => {
    return apiClient.get<Order[]>("/orders");
  },
  // ...getById, create, update, delete...
};
