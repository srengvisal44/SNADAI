import { Link } from "react-router-dom";

const Navbar = () => (
  <nav className="bg-white shadow px-4 py-2 flex justify-between">
    <Link to="/" className="font-bold text-xl">ArtMarket</Link>
    <div>
      <Link to="/login" className="ml-4">Login</Link>
    </div>
  </nav>
);

export default Navbar;
