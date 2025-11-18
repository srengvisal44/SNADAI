import { useForm } from "react-hook-form";
import { zodResolver } from "@hookform/resolvers/zod";
import { z } from "zod";
import { useAuth } from "../../hooks/useAuth";
import { useNavigate } from "react-router-dom";

const schema = z.object({
  email: z.string().email(),
  password: z.string().min(4),
});

type FormData = z.infer<typeof schema>;

const LoginPage = () => {
  const { login } = useAuth();
  const navigate = useNavigate();
  const { register, handleSubmit, formState } = useForm<FormData>({
    resolver: zodResolver(schema),
  });

  const onSubmit = (data: FormData) => {
    // Mock login: assign role based on email for demo
    const role = data.email.includes("artist")
      ? "artist"
      : data.email.includes("admin")
      ? "admin"
      : "buyer";
    login({
      id: "1",
      name: "Demo User",
      email: data.email,
      role,
    });
    navigate(`/${role}`);
  };

  return (
    <form
      className="max-w-sm mx-auto mt-16 p-6 bg-white rounded shadow"
      onSubmit={handleSubmit(onSubmit)}
    >
      <h2 className="text-xl font-bold mb-4">Login</h2>
      <input
        className="block w-full mb-2 border p-2 rounded"
        placeholder="Email"
        {...register("email")}
      />
      <input
        className="block w-full mb-2 border p-2 rounded"
        type="password"
        placeholder="Password"
        {...register("password")}
      />
      <button
        className="w-full bg-blue-600 text-white py-2 rounded"
        type="submit"
        disabled={formState.isSubmitting}
      >
        Login
      </button>
      {formState.errors.email && (
        <p className="text-red-500">{formState.errors.email.message}</p>
      )}
      {formState.errors.password && (
        <p className="text-red-500">{formState.errors.password.message}</p>
      )}
    </form>
  );
};

export default LoginPage;
