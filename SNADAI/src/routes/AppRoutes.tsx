import { BrowserRouter, Routes, Route } from "react-router-dom";
import ProtectedRoute from "./ProtectedRoute";
import Home from "../components/Home";
import Login from "../components/Login";
import BuyerDashboard from "../roles/buyer/pages/BuyerDashboard";
import ArtistDashboard from "../roles/artist/pages/ArtistDashboard";
import AdminDashboard from "../roles/admin/pages/AdminDashboard";

export default function AppRoutes() {
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/" element={<Home />} />
        <Route path="/auth" element={<Login />} />

        {/* Buyer */}
        <Route
          path="/account"
          element={
            <ProtectedRoute allowedRoles={["buyer"]}>
              <BuyerDashboard />
            </ProtectedRoute>
          }
        />

        {/* Artist */}
        <Route
          path="/studio"
          element={
            <ProtectedRoute allowedRoles={["artist"]}>
              <ArtistDashboard />
            </ProtectedRoute>
          }
        />

        {/* Admin */}
        <Route
          path="/admin"
          element={
            <ProtectedRoute allowedRoles={["admin"]}>
              <AdminDashboard />
            </ProtectedRoute>
          }
        />
      </Routes>
    </BrowserRouter>
  );
}
