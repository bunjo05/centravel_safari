import React from "react";
import { useState } from "react";
import { Link } from "react-router-dom";
import TripsData from "../TripsData";
import TrendingData from "./TrendingData";
import DividerImage from "../../assets/divider.png";

const Trending = () => {
  const [data] = useState(TrendingData);

  return (
    <div className="bg-[#fff] py-[130px] pb-[40px]">
      <div className="gap-2 mx-[20px] grid justify-center  text-center">
        <h2 className="text-[30px] font-bold ml-[50px]">Our Trips</h2>
        <img
          className="w-[200px] justify-center ml-[50px]"
          src={DividerImage}
          alt=""
        />
      </div>
      <div className="md:px-[40px] py-[20px] grid grid-auto-fit gap-3 ">
        {data.map((values) => {
          const { id, image, location, parkLabel, url } = values;
          return (
            <div
              className="md:mx-[20px] bg-[#fff] shadow-md rounded-md"
              key={id}
            >
              <img className="rounded-md" src={image} alt="" />
              <Link to={url}>
                <div className="m-[10px] cursor-pointer">
                  <h2 className="font-bold text-[20px] text-orange-900">
                    {location}
                  </h2>
                  <div className="flex justify-between text-[15px]">
                    <h3>{parkLabel}</h3>
                    <p>
                      (
                      {
                        TripsData.filter((trip) => trip.location === location)
                          .length
                      }
                      )
                    </p>
                  </div>
                </div>
              </Link>
            </div>
          );
        })}
      </div>
    </div>
  );
};

export default Trending;
