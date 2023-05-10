import { Sequelize } from "sequelize";

const db = new Sequelize("centraveldb", "root", "", {
  host: "localhost",
  dialect: "mysql",
});

export default db;
