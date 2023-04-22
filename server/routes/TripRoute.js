import express from "express";
import {
  getTrips,
  getTripsById,
  createTrip,
  updateTrip,
  deleteTrip,
} from "../controllers/Trips.js";

import { verifyUser } from "../middleware/AuthUser.js";

// const TripController = require("../controllers/Trips.js");

const router = express.Router();

router.get("/trips", getTrips);
router.get("/trips/:id", getTripsById);
router.post("/trips", verifyUser, createTrip);
router.patch("/trips/:id", verifyUser, updateTrip);
router.delete("/trips/:id", verifyUser, deleteTrip);

export default router;
