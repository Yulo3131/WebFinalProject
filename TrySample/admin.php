import { useState } from "react";
import { Card, CardContent, CardHeader } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Users, Home, BarChart, LogOut } from "lucide-react";
import { motion } from "framer-motion";

export default function AdminDashboard() {
  const [active, setActive] = useState("overview");

  const menu = [
    { id: "overview", label: "Overview", icon: <BarChart size={18} /> },
    { id: "users", label: "Users", icon: <Users size={18} /> },
    { id: "properties", label: "Properties", icon: <Home size={18} /> },
  ];

  return (
    <div className="min-h-screen grid grid-cols-12 bg-gray-100">
      {/* Sidebar */}
      <div className="col-span-2 bg-white shadow-lg p-4 flex flex-col justify-between">
        <div>
          <h1 className="text-xl font-bold mb-6">Admin Panel</h1>
          <div className="space-y-2">
            {menu.map((item) => (
              <button
                key={item.id}
                onClick={() => setActive(item.id)}
                className={`w-full flex items-center gap-2 p-2 rounded-xl transition ${
                  active === item.id
                    ? "bg-gray-200 font-semibold"
                    : "hover:bg-gray-100"
                }`}
              >
                {item.icon}
                {item.label}
              </button>
            ))}
          </div>
        </div>
        <Button className="w-full flex items-center gap-2 rounded-xl shadow">
          <LogOut size={16} /> Logout
        </Button>
      </div>

      {/* Main Content */}
      <div className="col-span-10 p-6 space-y-6">
        <motion.h2
          initial={{ opacity: 0, y: -10 }}
          animate={{ opacity: 1, y: 0 }}
          className="text-2xl font-bold"
        >
          {active.charAt(0).toUpperCase() + active.slice(1)}
        </motion.h2>

        {/* Overview Section */}
        {active === "overview" && (
          <div className="grid grid-cols-3 gap-4">
            <Card className="rounded-2xl shadow-md">
              <CardHeader>Total Users</CardHeader>
              <CardContent className="text-3xl font-bold">120</CardContent>
            </Card>
            <Card className="rounded-2xl shadow-md">
              <CardHeader>Active Rentals</CardHeader>
              <CardContent className="text-3xl font-bold">45</CardContent>
            </Card>
            <Card className="rounded-2xl shadow-md">
              <CardHeader>Available Units</CardHeader>
              <CardContent className="text-3xl font-bold">30</CardContent>
            </Card>
          </div>
        )}

        {/* Users Section */}
        {active === "users" && (
          <Card className="rounded-2xl shadow-md">
            <CardHeader className="font-semibold">Registered Users</CardHeader>
            <CardContent>
              <table className="w-full border-collapse">
                <thead>
                  <tr className="text-left border-b">
                    <th className="p-2">Name</th>
                    <th className="p-2">Email</th>
                    <th className="p-2">Role</th>
                  </tr>
                </thead>
                <tbody>
                  <tr className="border-b">
                    <td className="p-2">John Doe</td>
                    <td className="p-2">john@example.com</td>
                    <td className="p-2">User</td>
                  </tr>
                  <tr>
                    <td className="p-2">Jane Admin</td>
                    <td className="p-2">admin@example.com</td>
                    <td className="p-2">Admin</td>
                  </tr>
                </tbody>
              </table>
            </CardContent>
          </Card>
        )}

        {/* Properties Section */}
        {active === "properties" && (
          <div className="grid grid-cols-2 gap-4">
            <Card className="rounded-2xl shadow-md">
              <CardHeader>Apartment A</CardHeader>
              <CardContent>Status: Available</CardContent>
            </Card>
            <Card className="rounded-2xl shadow-md">
              <CardHeader>Apartment B</CardHeader>
              <CardContent>Status: Rented</CardContent>
            </Card>
          </div>
        )}
      </div>
    </div>
  );
}