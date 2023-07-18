import React, { useEffect, useState } from "react";
import axios from "axios";
import { ImLocation2 } from "react-icons/im";
import { AiFillStar, AiOutlineClockCircle } from "react-icons/ai";
// import { Link } from "react-router-dom";

// import { BsFillCalendarEventFill } from "react-icons/bs";

const TripsPage = () => {
  const [trips, setTrips] = useState([]);
  const serverURL = "http://localhost:8001";

  useEffect(() => {
    getTrips();
  }, []);

  const getTrips = async () => {
    const response = await axios.get(`${serverURL}/api/trips`);
    setTrips(response.data);
  };

  return (
    <div className="py-[100px]">
      <div className=" items-center grid grid-auto-fit gap-6 mx-[20px] my-[20px] px-[10px] py-[20px]">
        {trips.map((trip, index) => {
          return (
            <div className="grid grid-auto-fit" key={index}>
              <div className="w-[300px] gap-5 hover:border-l-[3px] border-[1px] rounded-lg border-[#814126]">
                <img
                  className="w-[300px] rounded-lg"
                  src={`${serverURL}/storage/${trip.tripImage}`}
                  alt=""
                />

                <div className="px-[10px] pt-[10px] flex flex-col gap-[1px]">
                  <div>
                    <a href={`/details/${trip.id}`}>
                      <h2 className="font-bold text-[18px] hover:text-[#007bff] text-[#814126]">
                        {trip.tripName}
                      </h2>
                    </a>
                  </div>
                  <div className="flex justify-between">
                    <div className="flex items-center text-[#F3A801] font-bold gap-2">
                      <i className="">
                        <ImLocation2 />
                      </i>
                      <p>{trip.location}</p>
                    </div>
                    <div className="flex items-center gap-2">
                      <i className="text-[#F1CA4B]">
                        <AiFillStar />
                      </i>
                      <p>{trip.rating}</p>
                    </div>
                  </div>
                  <div className="flex justify-between gap-2">
                    <div className="flex items-center gap-[1px]">
                      <h3 className="font-bold text-[25px] text-[#FF4600]">
                        ${trip.minPrice}
                      </h3>
                      <p className="font-bold"> / Person</p>
                    </div>
                    <div className="flex items-center gap-1 font-bold">
                      <i>
                        <AiOutlineClockCircle />
                      </i>
                      <h2>{`${trip.minDays} Days`}</h2>
                    </div>
                  </div>
                </div>

                <div className="bg-[#814126] mt-[15px] p-[5px] text-center text-[#fff] rounded-md hover:font-bold">
                  <button>Book Now</button>
                </div>
              </div>
            </div>
          );
        })}
      </div>
    </div>
  );
};

export default TripsPage;
