import React, { useEffect, useState } from "react";
import axios from "axios";
import { Link } from "react-router-dom";
import { AiFillStar } from "react-icons/ai";
import { BsFillCalendarEventFill } from "react-icons/bs";

const TripsPage = () => {
  const [trips, setTrips] = useState([]);

  useEffect(() => {
    getTrips();
  }, []);
  const getTrips = async () => {
    const response = await axios.get("http://localhost:5000/trips");
    setTrips(response.data);
  };
  return (
    <div className="py-[100px]">
      <div className=" items-center grid grid-auto-fit gap-6 mx-[20px] my-[20px] px-[10px] py-[20px]">
        {trips.map((trip, index) => (
          <div>
            <img
              className=" md:w-[300px] md:h-[200px] sm:my-[10px] sm:w-[400px] transition duration-500 md:hover:scale-100"
              src={trip.TripImage}
              alt=""
            />

            <div className="flex justify-between pl-[10px] pr-[10px]">
              <p className="text-[14px] mt-[2px] border-b-[3px] border-b-[#F3A800] border-t-[1px] border-t-[#F3A800] rounded-md font-bold px-[5px] cursor-pointer">
                {trip.Location}
              </p>
              <div className="flex">
                <p className="text-[#F3A800] text-[14px] mt-[2px]">
                  {trip.Rating}
                </p>
                <i className="pt-[5px] ml-[5px] text-[#F3A800]">
                  <AiFillStar />
                </i>
              </div>
            </div>
            <Link to={`/details/${trip.uuid}`}>
              <h1 className="my-[5px] cursor-pointer font-bold text-[18px] hover:text-[#F3A800] mx-[10px]">
                {trip.TripName}
              </h1>
            </Link>
            <p className="border-b-[2px] border-[#F3A800] my-[5px] mx-[10px]">
              {trip.Description}
            </p>
            <div className="flex justify-between px-[10px] pb-[10px]">
              <div className="flex">
                <i className="mt-[5px] mr-[5px] text-[#F3A800] cursor-pointer">
                  <BsFillCalendarEventFill />
                </i>
                <p>{`From ${trip.Days} days`}</p>
              </div>
              <p className="font-bold hover:text-[#F3A800] cursor-pointer ">
                {`$ ${trip.MinPrice}`}
              </p>
            </div>
            <div className=" px-[5px] pb-[10px] flex justify-between mx-[5px] mb-[10px]">
              <Link to={`/details/${trip.uuid}`}>Details</Link>
              <Link to={`/book/${trip.uuid}`}>Book Now</Link>
              {/* <button className="hover:text-[#F3A800]">
              {MoreDetailsButton}
            </button> */}
              {/* <button className="bg-[#F3A800] rounded-full px-[10px] hover:text-[#FFF] cursor-pointer">
              {BookNowButton}
            </button> */}
            </div>
          </div>
        ))}
      </div>
    </div>
  );
};

export default TripsPage;
