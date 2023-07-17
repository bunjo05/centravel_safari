import axios from "axios";
import React, { useEffect, useState } from "react";

const Trending = () => {
  const [data, setData] = useState([]);
  const [records, setRecords] = useState(data);

  useEffect(() => {
    axios
      .get(`http://localhost:8001/api/trips`)
      .then((res) => setData(res.data))
      .catch((err) => console.log(err));
  }, []);

  const Filter = (event) => {
    setRecords(data.filter((f) => f.trending.toLowerCase().includes("yes")));
  };

  return (
    <div>
      {records.map((trip, index) => {
        <h1> {trip.tripName}</h1>;
      })}
    </div>
  );
};

export default Trending;
