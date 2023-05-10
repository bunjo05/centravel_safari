import { Sequelize } from "sequelize";
import db from "../config/Database.js";

const { DataTypes } = Sequelize;

const Trip = db.define(
  "trip",
  {
    uuid: {
      type: DataTypes.STRING,
      defaultValue: DataTypes.UUIDV4,
      allowNull: false,
      validate: {
        notEmpty: true,
      },
    },
    image: DataTypes.STRING,
    url: DataTypes.STRING,
    TripName: DataTypes.STRING,
    TripLocation: DataTypes.STRING,
    Site: DataTypes.STRING,
    Days: DataTypes.INTEGER,
    Rating: DataTypes.INTEGER,
    Suitable: DataTypes.STRING,
    TripAdvise: DataTypes.STRING,
    TripIncludes: DataTypes.STRING,
    TripItinerary: DataTypes.STRING,
    TripExcludes: DataTypes.STRING,
    ShortDescription: DataTypes.STRING,
    DetailedDescription: DataTypes.STRING,
    TripOverview: DataTypes.STRING,
    MinAge: DataTypes.INTEGER,
    SoloPrice: DataTypes.INTEGER,
    CouplePrice: DataTypes.INTEGER,
    TrendingTrip: DataTypes.BOOLEAN,
    Published: DataTypes.BOOLEAN,
  },
  {
    freezeTableName: true,
  }
);

export default Trip;

(async () => {
  await db.sync();
})();
