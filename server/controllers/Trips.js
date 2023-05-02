import Trip from "../models/TripModel.js";
import User from "../models/UserModel.js";
import { Op } from "sequelize";

// Upload image
// const multer = require("multer");
// const path = require("path");

export const getTrips = async (req, res) => {
  try {
    let response;
    response = await Trip.findAll({
      attributes: [
        "uuid",
        "image",
        "TripName",
        "Location",
        "Site",
        "Rating",
        "Days",
        "Suitable",
        "Species",
        "TripAdvise",
        "TripIncludes",
        "TripExcludes",
        "TripItinerary",
        "Description",
        "TripOverview",
        "MinAge",
        "MinPrice",
        "SoloPrice",
        "CouplePrice",
        "ShortDescription",
      ],
    });

    res.status(200).json(response);
  } catch (error) {
    res.status(500).json({ msg: error.message });
  }
};

export const getTripsById = async (req, res) => {
  try {
    const trip = await Trip.findOne({
      where: {
        uuid: req.params.id,
      },
    });
    if (!trip) return res.status(404).json({ msg: "Data not found" });
    let response;

    response = await Trip.findOne({
      attributes: [
        "uuid",
        "image",
        "TripName",
        "Location",
        "Site",
        "Rating",
        "Days",
        "Suitable",
        "Species",
        "TripAdvise",
        "TripIncludes",
        "TripExcludes",
        "TripItinerary",
        "Description",
        "TripOverview",
        "MinAge",
        "MinPrice",
        "SoloPrice",
        "CouplePrice",
        "ShortDescription",
      ],
      where: {
        id: trip.id,
      },
    });

    res.status(200).json(response);
  } catch (error) {
    res.status(500).json({ msg: error.message });
  }
};

export const createTrip = async (req, res) => {
  const {
    image,
    TripName,
    Location,
    Site,
    Rating,
    Days,
    Suitable,
    Species,
    TripAdvise,
    TripIncludes,
    TripExcludes,
    TripItinerary,
    Description,
    TripOverview,
    MinAge,
    MinPrice,
    SoloPrice,
    CouplePrice,
    ShortDescription,
  } = req.body;
  try {
    await Trip.create({
      image: image,
      TripName: TripName,
      Location: Location,
      Site: Site,
      Rating: Rating,
      Days: Days,
      Suitable: Suitable,
      Species: Species,
      TripAdvise: TripAdvise,
      TripIncludes: TripIncludes,
      TripExcludes: TripExcludes,
      TripItinerary: TripItinerary,
      Description: Description,
      TripOverview: TripOverview,
      MinAge: MinAge,
      MinPrice: MinPrice,
      SoloPrice: SoloPrice,
      CouplePrice: CouplePrice,
      ShortDescription: ShortDescription,
      userId: req.userId,
    });
    res.status(201).json({ msg: "Trip created Successfully" });
  } catch (error) {
    res.status(500).json({ msg: error.message });
  }
};

export const updateTrip = async (req, res) => {
  try {
    const trip = await Trip.findOne({
      where: {
        uuid: req.params.id,
      },
    });
    if (!trip) return res.status(404).json({ msg: "Data not found" });
    const {
      image,
      TripName,
      Location,
      Site,
      Rating,
      Days,
      Suitable,
      Species,
      TripAdvise,
      TripIncludes,
      TripExcludes,
      TripItinerary,
      Description,
      TripOverview,
      MinAge,
      MinPrice,
      SoloPrice,
      CouplePrice,
      ShortDescription,
    } = req.body;
    if (req.role === "admin") {
      await Trip.update(
        {
          image,
          TripName,
          Location,
          Site,
          Rating,
          Days,
          Suitable,
          Species,
          TripAdvise,
          TripIncludes,
          TripExcludes,
          TripItinerary,
          Description,
          TripOverview,
          MinAge,
          MinPrice,
          SoloPrice,
          CouplePrice,
          ShortDescription,
        },
        {
          where: {
            [Op.and]: [{ id: trip.id }, { userId: req.userId }],
          },
        }
      );
    }
    res.status(200).json({ msg: "Trip updated successfully" });
  } catch (error) {
    res.status(500).json({ msg: error.message });
  }
};

export const deleteTrip = async (req, res) => {
  try {
    const trip = await Trip.findOne({
      where: {
        uuid: req.params.id,
      },
    });
    if (!trip) return res.status(404).json({ msg: "Data not found" });
    const {
      image,
      TripName,
      Location,
      Site,
      Rating,
      Days,
      Suitable,
      Species,
      TripAdvise,
      TripIncludes,
      TripExcludes,
      TripItinerary,
      Description,
      TripOverview,
      MinAge,
      MinPrice,
      SoloPrice,
      CouplePrice,
      ShortDescription,
    } = req.body;
    if (req.role === "admin") {
      await Trip.destroy({
        where: {
          id: trip.id,
        },
      });
    } else {
      if (req.userId !== trip.userId)
        return res.status(403).json({ msg: "Trip not found" });
      await Trip.destroy({
        where: {
          [Op.and]: [{ id: trip.id }, { userId: req.userId }],
        },
      });
    }
    res.status(200).json({ msg: "Trip deleted successfully" });
  } catch (error) {
    res.status(500).json({ msg: error.message });
  }
};

// const upload = multer({
//   storage: storage,
//   limits: { fileSize: "1000000" },
//   fileFilter: (req, file, cb) => {
//     const fileTypes = /jpeg|jpg|png|gif/;
//     const mimetype = fileTypes.test(file.mimetype);
//     const extname = fileTypes.test(path.extname(file.originalname));

//     if (mimetype && extname) {
//       return cb(null, true);
//     }
//     cb("Give proper files formate to upload");
//   },
// }).single("image");

// module.exports = {
//   upload,
// };
