import { Sequelize } from "sequelize";
import db from "../config/Database.js";
import Users from "./UserModel.js";

const { DataTypes } = Sequelize;

const Trips = db.define(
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
    image: {
      type: DataTypes.STRING,
      // allowNull: false,
      // validate: {
      //   notEmpty: true,
      //   len: [3, 100],
      // },
    },
    TripName: {
      type: DataTypes.STRING,
      allowNull: false,
      validate: {
        notEmpty: {
          notEmpty: true,
        },
      },
    },
    Location: {
      type: DataTypes.STRING,
      allowNull: false,
      validate: {
        notEmpty: true,
      },
    },
    Site: {
      type: DataTypes.STRING,
      allowNull: false,
      validate: {
        notEmpty: true,
      },
    },
    Rating: {
      type: DataTypes.INTEGER,
      allowNull: false,
      validate: {
        notEmpty: true,
      },
    },
    Days: {
      type: DataTypes.INTEGER,
      allowNull: false,
      validate: {
        notEmpty: true,
      },
    },
    Suitable: {
      type: DataTypes.STRING,
      allowNull: false,
      validate: {
        notEmpty: true,
      },
    },
    Species: {
      type: DataTypes.STRING,
      // allowNull: false
    },
    TripAdvise: {
      type: DataTypes.STRING,
    },
    TripIncludes: {
      type: DataTypes.STRING,
    },
    TripExcludes: {
      type: DataTypes.STRING,
    },
    TripItinerary: {
      type: DataTypes.STRING,
    },
    Description: {
      type: DataTypes.STRING,
    },
    TripOverview: {
      type: DataTypes.STRING,
    },
    MinAge: {
      type: DataTypes.INTEGER,
    },
    MinPrice: {
      type: DataTypes.INTEGER,
    },
    SoloPrice: {
      type: DataTypes.INTEGER,
    },
    CouplePrice: {
      type: DataTypes.INTEGER,
    },
    ShortDescription: {
      type: DataTypes.STRING,
    },
  },
  {
    freezeTableName: true,
  }
);
Users.hasMany(Trips);
Trips.belongsTo(Users, { foreignKey: "userId" });

export default Trips;
