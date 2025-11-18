import { Artwork } from "../types/artwork";
import { apiClient } from "./apiClient";

export const artworkService = {
  getAll: async (): Promise<Artwork[]> => {
    return apiClient.get<Artwork[]>("/artworks");
  },
  // ...getById, create, update, delete...
};
