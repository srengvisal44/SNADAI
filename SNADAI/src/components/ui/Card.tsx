import { ReactNode } from "react";

const Card = ({ children }: { children: ReactNode }) => (
  <div className="bg-white rounded shadow p-4">{children}</div>
);

export default Card;
