import Trip from "../models/TripModel.js";
import path from "path";
import fs from "fs";

export const getTrips = async (req, res) => {
  try {
    const response = await Trip.findAll();
    res.json(response);
  } catch (error) {
    console.log(error.message);
  }
};

export const getTripsById = async (req, res) => {
  try {
    const response = await Trip.findOne({
      where: {
        uuid: req.params.id,
      },
    });
    res.json(response);
  } catch (error) {
    console.log(error.message);
  }
};

export const saveTrip = (req, res) => {
  if (req.files === null)
    return res.status(400).json({ msg: "No File Uploaded" });
  const TripName = req.body.TripName;
  const TripLocation = req.body.TripLocation;
  const Site = req.body.Site;
  const Days = req.body.Days;
  const Suitable = req.body.Suitable;
  const TripAdvise = req.body.TripAdvise;
  const TripIncludes = req.body.TripIncludes;
  const TripExcludes = req.body.TripExcludes;
  const ShortDescription = req.body.ShortDescription;
  const DetailedDescription = req.body.DetailedDescription;
  const TripOverview = req.body.TripOverview;
  const MinAge = req.body.MinAge;
  const SoloPrice = req.body.SoloPrice;
  const CouplePrice = req.body.CouplePrice;
  const file = req.files.file;
  const fileSize = file.data.length;
  const ext = path.extname(file.name);
  const fileName = file.md5 + ext;
  const url = `${req.protocol}://${req.get("host")}/images/${fileName}`;
  const allowedType = [".png", ".jpg", ".jpeg"];

  if (!allowedType.includes(ext.toLowerCase()))
    return res.status(422).json({ msg: "Invalid Images" });
  if (fileSize > 5000000)
    return res.status(422).json({ msg: "Image must be less than 5 MB" });

  file.mv(`./public/images/${fileName}`, async (err) => {
    if (err) return res.status(500).json({ msg: err.message });
    try {
      await Trip.create({
        TripName: TripName,
        image: fileName,
        url: url,
        TripLocation: TripLocation,
        Site: Site,
        Days: Days,
        Suitable: Suitable,
        TripAdvise: TripAdvise,
        TripIncludes: TripIncludes,
        TripExcludes: TripExcludes,
        ShortDescription: ShortDescription,
        DetailedDescription: DetailedDescription,
        TripOverview: TripOverview,
        MinAge: MinAge,
        SoloPrice: SoloPrice,
        CouplePrice: CouplePrice,
      });
      res.status(201).json({ msg: "Trip Created Successfuly" });
    } catch (error) {
      console.log(error.message);
    }
  });
};

export const updateTrip = async (req, res) => {
  const trip = await Trip.findOne({
    where: {
      id: req.params.id,
    },
  });
  if (!trip) return res.status(404).json({ msg: "No Data Found" });

  let fileName = "";
  if (req.files === null) {
    fileName = trip.image;
  } else {
    const file = req.files.file;
    const fileSize = file.data.length;
    const ext = path.extname(file.name);
    fileName = file.md5 + ext;
    const TripName = req.body.TripName;
    const TripLocation = req.body.TripLocation;
    const Site = req.body.Site;
    const Days = req.body.Days;
    const Suitable = req.body.Suitable;
    const TripAdvise = req.body.TripAdvise;
    const TripIncludes = req.body.TripIncludes;
    const TripExcludes = req.body.TripExcludes;
    const ShortDescription = req.body.ShortDescription;
    const DetailedDescription = req.body.DetailedDescription;
    const TripOverview = req.body.TripOverview;
    const MinAge = req.body.MinAge;
    const SoloPrice = req.body.SoloPrice;
    const CouplePrice = req.body.CouplePrice;
    const allowedType = [".png", ".jpg", ".jpeg"];

    if (!allowedType.includes(ext.toLowerCase()))
      return res.status(422).json({ msg: "Invalid Images" });
    if (fileSize > 5000000)
      return res.status(422).json({ msg: "Image must be less than 5 MB" });

    const filepath = `./public/images/${trip.image}`;
    fs.unlinkSync(filepath);

    file.mv(`./public/images/${fileName}`, (err) => {
      if (err) return res.status(500).json({ msg: err.message });
    });
  }
  // const name = req.body.title;
  const TripName = req.body.TripName;
  const TripLocation = req.body.TripLocation;
  const Site = req.body.Site;
  const Days = req.body.Days;
  const Suitable = req.body.Suitable;
  const TripAdvise = req.body.TripAdvise;
  const TripIncludes = req.body.TripIncludes;
  const TripExcludes = req.body.TripExcludes;
  const ShortDescription = req.body.ShortDescription;
  const DetailedDescription = req.body.DetailedDescription;
  const TripOverview = req.body.TripOverview;
  const MinAge = req.body.MinAge;
  const SoloPrice = req.body.SoloPrice;
  const CouplePrice = req.body.CouplePrice;
  const file = req.files.file;
  const fileSize = file.data.length;
  const ext = path.extname(file.name);
  const url = `${req.protocol}://${req.get("host")}/images/${fileName}`;

  try {
    await Trip.update(
      {
        TripName: TripName,
        image: fileName,
        url: url,
        TripLocation: TripLocation,
        Site: Site,
        Days: Days,
        Suitable: Suitable,
        TripAdvise: TripAdvise,
        TripIncludes: TripIncludes,
        TripExcludes: TripExcludes,
        ShortDescription: ShortDescription,
        DetailedDescription: DetailedDescription,
        TripOverview: TripOverview,
        MinAge: MinAge,
        SoloPrice: SoloPrice,
        CouplePrice: CouplePrice,
      },
      {
        where: {
          id: req.params.id,
        },
      }
    );
    res.status(200).json({ msg: "Trip Updated Successfuly" });
  } catch (error) {
    console.log(error.message);
  }
};

export const deleteTrip = async (req, res) => {
  try {
    const trip = await Trip.findOne({
      where: {
        uuid: req.params.id,
      },
    });
    if (!trip) return res.status(404).json({ msg: "Trip not found" });
    const {
      TripLocation,
      Site,
      Days,
      Suitable,
      TripAdvise,
      TripIncludes,
      TripExcludes,
      ShortDescription,
      DetailedDescription,
      TripOverview,
      MinAge,
      SoloPrice,
      CouplePrice,
      file,
      url,
    } = req.body;
    if (req.role === "admin") {
      await Trip.destroy({
        where: {
          id: trip.uuid,
        },
      });
    } else {
      if (req.userId !== trip.userId)
        return res.status(403).json({ msg: "Forbidden Access" });
      await Trip.destroy({
        where: {
          [Op.and]: [{ id: trip.uuid }, { userId: req.userId }],
        },
      });
    }
    res.status(200).json({ msg: "Trip deleted successfully" });
  } catch (error) {
    res.status(500).json({ msg: error.message });
  }
};
