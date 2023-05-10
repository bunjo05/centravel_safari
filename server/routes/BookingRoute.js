import express from "express";
import {
  getBookings,
  getBookingById,
  saveBooking,
  updateBooking,
  deleteBooking,
} from "../controllers/Booking.js";
import { verifyUser } from "../middleware/AuthUser.js";

const router = express.Router();

router.get("/bookings", verifyUser, getBookings);
router.get("/bookings/:id", verifyUser, getBookingById);

router.post("/bookings", saveBooking);
router.patch("/bookings.:id", verifyUser, updateBooking);
router.delete("/bookings/:id", verifyUser, deleteBooking);

export default router;
