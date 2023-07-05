import React, { useEffect, useState } from "react";
import axios from "axios";
// import { Link } from "react-router-dom";
// import { AiFillStar } from "react-icons/ai";
// import { BsFillCalendarEventFill } from "react-icons/bs";

const TripsPage = () => {
  const [trips, setTrips] = useState([]);

  useEffect(() => {
    getTrips();
  }, []);

  const getTrips = async () => {
    const response = await axios.get(`http://localhost:8001/api/trips`);
    setTrips(response.data);
  };

  return (
    <div className="py-[100px]">
      <div className=" items-center grid grid-auto-fit gap-6 mx-[20px] my-[20px] px-[10px] py-[20px]">
        {trips.map((trip, index) => (
          <h2>{trip.tripName}</h2>
        ))}
      </div>
    </div>
  );
};

export default TripsPage;
