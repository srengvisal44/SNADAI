import { InputHTMLAttributes } from "react";

const Input = (props: InputHTMLAttributes<HTMLInputElement>) => (
  <input
    className="border rounded px-3 py-2 w-full"
    {...props}
  />
);

export default Input;
