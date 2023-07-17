import React, { useEffect, useState } from "react";
import axios from "axios";
import { Link } from "react-router-dom";

import DividerImage from "../../assets/divider.png";

const Trending = () => {
  const [trips, setTrips] = useState([]);

  useEffect(() => {
    getTrips();
  }, []);

  const getTrips = async () => {
    const response = await axios.get(`http://localhost:8001/api/trending`);
    setTrips(response.data);
  };

  return (
    <div className="bg-[#fff] py-[150px] ">
      <div className="gap-2 mx-[20px] grid justify-center  text-center">
        <h2 className="text-[30px] font-bold ml-[50px]">Our Trips</h2>
        <img
          className="w-[200px] justify-center ml-[50px]"
          src={DividerImage}
          alt=""
        />
      </div>
      <div className="md:px-[40px] py-[20px] grid grid-auto-fit gap-3 ">
        {trips.map((trip, index) => {
          // const { id, image, location, parkLabel, url } = values;
          return (
            <div
              className="md:mx-[20px] bg-[#fff] shadow-md rounded-md"
              key={index}
            >
              <div className="m-[10px] cursor-pointer">
                <div className="flex justify-between text-[15px]">
                  <p>
                    {trips.filter((trip) => trip.trending === "yes").length}
                  </p>
                </div>
              </div>
              {/* </Link> */}
            </div>
          );
        })}
      </div>
    </div>
  );
};

export default Trending;
