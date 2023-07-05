import React, { useEffect, useState } from "react";
import { useParams } from "react-router-dom";
import { Link } from "react-router-dom";
// import TripsData from "../TripsData";
// import Tablet from "./Tablet";
import axios from "axios";

const TripDetails = () => {
  const { id } = useParams();
  const [trip, setTrip] = useState([]);

  useEffect(() => {
    getTripsById();
  }, [id]);

  const getTripsById = async () => {
    const trip = await axios.get(`http://localhost:5000/trips/${id}`);
    setTrip(trip.data);
  };
  // const trip = TripsData.filter((trip) => trip.id === +routeParams.id)[0];

  return (
    <div className=" pt-[100px]">
      <div className=" h-[200px] bg-gradient-to-r from-[#824026] to-[#F3A800]">
        <h2 className="Text flex justify-center text-center font-sans text-[50px] text-[#fff] align-center font-bold sm:pt-[40px] md:pt-[50px]">
          {trip.TripName}
        </h2>
      </div>
      {/* Icons Section  Starts*/}
      <div className="font-sans md:grid grid-auto-fit hidden gap-5 my-[40px] mx-[70px]">
        <div className="flex">
          <i className="text-[60px] mr-[10px] mt-[5px] text-[#F3A800]">
            {trip.DurationIcon}
          </i>
          <div className="text-[20px]">
            <h2 className="font-bold text-[25px]">{trip.daysLabel}</h2>
            <p>{trip.days}</p>
          </div>
        </div>
        <div className="flex">
          <i className="text-[60px] mr-[10px] mt-[5px] text-[#F3A800]">
            {trip.GroupIcon}
          </i>
          <div className="text-[20px]">
            <h2 className="font-bold text-[25px]">{trip.groupLabel}</h2>
            <p>{trip.group}</p>
          </div>
        </div>
        <div className="flex">
          <i className="text-[60px] mr-[10px] mt-[5px] text-[#F3A800]">
            {trip.PersonIcon}
          </i>
          <div className="text-[20px]">
            <h2 className="font-bold text-[25px]">{trip.Years}</h2>
            <p>{trip.AgeRange}</p>
          </div>
        </div>

        <div className="flex">
          <i className="text-[60px] mr-[10px] mt-[5px] text-[#F3A800]">
            {trip.PriceIcon}
          </i>
          <div className="text-[20px]">
            <h2 className="font-bold text-[25px]">{trip.PriceLabel}</h2>
            <p>{trip.Price}</p>
          </div>
        </div>
      </div>
      {/* Icons Section Ends */}
      <div
        className="grid grid-auto-fit gap-5 sm:mx-[30px] md:mx-[50px] pb-[30px]"
        key={trip.id}
      >
        <div>
          <img className="rounded-lg w-full" src={trip.url} alt="" />
        </div>
        <div className="bg-[#fff] shadow-md flex flex-col px-[30px] py-[10px] content-center rounded-lg">
          <p>{trip.TripOverview}</p>
          <div className="flex gap-2">
            <Link
              className="py-[10px] mt-[30px] w-full bg-[#F3A800] hover:text-[#fff] hover:bg-[#824026] rounded-lg text-center"
              to={`/book/${trip.uuid}`}
            >
              Book Now
            </Link>
          </div>
        </div>
      </div>
      <div className="md:px-[70px] px-[20px] pb-[40px]">{/* <Tablet /> */}</div>
    </div>
  );
};

export default TripDetails;
