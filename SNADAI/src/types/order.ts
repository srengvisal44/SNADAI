export interface Order {
  id: string;
  buyerId: string;
  artworkId: string;
  status: "pending" | "completed" | "cancelled";
  createdAt: string;
  // ...other fields...
}
