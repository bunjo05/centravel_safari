import { BrowserRouter, Routes, Route } from "react-router-dom";
import ProductList from "./components/ProductList";
import AddProduct from "./components/AddProduct";
import EditProduct from "./components/EditProduct";
import Dashboard from "./pages/Dashboard";
import Login from "./components/Login";
import AddTrip from "./pages/AddTrip";
import Trips from "./pages/Trips";
import "./index.css";
import EditTrip from "./pages/EditTrip";
import Bookings from "./pages/Bookings";
import SingleBooking from "./pages/SingleBooking";
import EditBooking from "./pages/EditBooking";
// import BookingList from "./components/BookingList";

function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/" element={<Login />} />
        <Route path="/dashboard" element={<Dashboard />} />
        <Route path="/products" element={<ProductList />} />
        <Route path="add" element={<AddProduct />} />
        <Route path="edit/:id" element={<EditProduct />} />
        <Route path="/trips" element={<Trips />} />
        <Route path="/trips/add" element={<AddTrip />} />
        <Route path="/trips/edit/:id" element={<EditTrip />} />
        <Route path="/bookings" element={<Bookings />} />
        <Route path="/bookings/view/:id" element={<SingleBooking />} />
        <Route path="/bookings/edit/:id" element={<EditBooking />} />
      </Routes>
    </BrowserRouter>
  );
}

export default App;
