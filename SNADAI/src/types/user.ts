export type UserRole = "buyer" | "artist" | "admin";

export interface User {
  id: string;
  name: string;
  email: string;
  role: UserRole;
}
