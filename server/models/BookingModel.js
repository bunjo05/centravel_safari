import { Sequelize } from "sequelize";
import db from "../config/Database.js";

const { DataTypes } = Sequelize;

const Booking = db.define(
  "booking",
  {
    fName: DataTypes.STRING,
    lName: DataTypes.STRING,
    email: DataTypes.STRING,
    pNumber: DataTypes.STRING,
    sdate: DataTypes.STRING,
    country: DataTypes.STRING,
    message: DataTypes.STRING,
    TripName: DataTypes.STRING,
    TripIncludes: DataTypes.STRING,
    TripExcludes: DataTypes.STRING,
    TripImage: DataTypes.STRING,
  },
  {
    freezeTableName: true,
  }
);
export default Booking;

(async () => {
  await db.sync();
})();
