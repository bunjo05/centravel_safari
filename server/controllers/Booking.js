import Booking from "../models/BookingModel.js";
import path from "path";
import fs from "fs";

export const getBookings = async (req, res) => {
  try {
    const response = await Booking.findAll();
    res.json(response);
  } catch (error) {
    console.log(error.message);
  }
};

export const getBookingById = async (req, res) => {
  try {
    const response = await Booking.findOne({
      where: {
        id: req.params.id,
      },
    });
    res.json(response);
  } catch (error) {
    console.log(error.message);
  }
};

export const saveBooking = async (req, res) => {
  const {
    fName,
    lName,
    email,
    pNumber,
    sdate,
    country,
    message,
    TripName,
    TripIncludes,
    TripExcludes,
    TripItinerary,
    TripImage,
  } = req.body;
  try {
    await Booking.create({
      fName: fName,
      lName: lName,
      email: email,
      pNumber: pNumber,
      sdate: sdate,
      country: country,
      message: message,
      TripName: TripName,
      TripIncludes: TripIncludes,
      TripExcludes: TripExcludes,
      TripItinerary: TripItinerary,
      TripImage: TripImage,
    });
    res.status(201).json({ msg: "Booking created Successfully" });
  } catch (error) {
    res.status(500).json({ msg: error.message });
  }
};

export const updateBooking = async (req, res) => {
  try {
    const booking = await Booking.findOne({
      where: {
        uuid: req.params.id,
      },
    });
    if (!booking) return res.status(404).json({ msg: "Booking not found" });
    const { fName, lName, email, pNumber, sdate, country, message, TripName } =
      req.body;
    if ((req, role === "admin")) {
      await Booking.update(
        { fName, lName, email, pNumber, sdate, country, message, TripName },
        {
          where: {
            id: booking.id,
          },
        }
      );
    } else {
      if (req.userId !== booking.userId)
        return res.status(403).json({ msg: "Forbidden access" });
      await Booking.update(
        { fName, lName, email, pNumber, sdate, country, message, TripName },
        {
          where: {
            [Op.and]: [{ id: booking.id }, { userId: req.userId }],
          },
        }
      );
    }
    res.status(200).json({ msg: "Booking updates successfully" });
  } catch (error) {
    res.status(500).json({ msg: error.message });
  }
};

export const deleteBooking = async (req, res) => {
  try {
    const booking = await Booking.findOne({
      where: {
        id: req.params.id,
      },
    });
    if (!booking) return res.status(404).json({ msg: "Booking not found" });
    const { fName, lName, email, pNumber, sdate, country, message, TripName } =
      req.body;
    if (req.role === "admin") {
      await Booking.destroy({
        where: {
          id: booking.id,
        },
      });
    } else {
      if (req.userId !== booking.userId)
        return res.status(403).json({ msg: "Forbidden access" });
      await Booking.destroy({
        where: {
          [Op.and]: [{ id: booking.id }, { userId: req.userId }],
        },
      });
    }
    res.status(200).json({ msg: "Booking deleted successfully" });
  } catch (error) {
    res.status(500).json({ msg: error.message });
  }
};
