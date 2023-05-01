import { Sequelize } from "sequelize";

const db = new Sequelize({
  username: "root",
  password: "",
  database: "centravel_db_new",
  host: "localhost",
  dialect: "mysql",
});

export default db;
