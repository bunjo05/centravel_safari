import React from "react";
import TripsData from "./TripsData";
import { useParams } from "react-router-dom";

const Booking = () => {
  const routeParams = useParams();
  const trip = TripsData.filter((trip) => trip.id === +routeParams.id)[0];

  return (
    <div className="grid grid-auto-fit gap-10 py-[30px] pt-[100px]">
      <div className="my-[10px] mx-[10px] shadow-lg flex flex-col items-center py-[10px] rounded-lg">
        <div className="flex my-[20px] m-2 p-2 gap-5 items-center  rounded-lg shadow-md">
          <img
            className="w-[150px] mx-[2px] rounded-lg"
            src={trip.image}
            alt=""
          />
          <div className="flex flex-col gap-3 justify-center">
            <h2 className="text-[20px] text-[#824026] font-bold text-center border-b-[1px]">
              {trip.TripName}
            </h2>
            <p>{trip.Description}</p>
          </div>
        </div>

        <div className="flex gap-7 px-[10px]">
          <div>
            <p className="font-bold">BOOKING FEE INCLUDES</p>
            <p>{trip.Tripincludes}</p>
          </div>
          <div>
            <p className="font-bold"> BOOKING FEE EXCLUDES</p>
            <p>{trip.Tripexcludes}</p>
          </div>
        </div>
      </div>
      <form className="px-[30px] py-[20px] pt-[30px] mt-[20px] bg-[#fff] shadow-[#c3c3c3] shadow-md rounded-lg ">
        <h2 className="text-[25px] text-center font-bold border-b-[2px] border-b-[#824026] mb-[30px]">
          Booking Form
        </h2>
        <div className=" grid grid-auto-fit gap-5 items-center justify-center">
          <div className="grid grid-auto-fit gap-2">
            <label htmlFor="fName">First Name</label>
            <input
              className="border-b-[1px] border-b-[#000] outline-none h-[30px] px-[5px]"
              type="text"
              name="fName"
              id="fName"
              placeholder="First Name"
            />
          </div>
          <div className="grid grid-auto-fit gap-2">
            <label htmlFor="lName">Last Name</label>
            <input
              className="border-b-[1px] border-b-[#000] outline-none h-[30px] px-[5px]"
              type="text"
              name="lName"
              id="lName"
              placeholder="Last Name"
            />
          </div>
          <div className="grid grid-auto-fit gap-2">
            <label htmlFor="email">Email</label>
            <input
              className="border-b-[1px] border-b-[#000] outline-none h-[30px] px-[5px]"
              type="email"
              name="email"
              id="email"
              placeholder="Enter your Email Address"
            />
          </div>
          <div className="grid grid-auto-fit gap-2">
            <label htmlFor="pNumber">Phone Number</label>

            <input
              className="border-b-[1px] border-b-[#000] outline-none h-[30px] px-[5px]"
              type="tel"
              name="pNumber"
              id="pNumber"
              placeholder="Phone Number with country code"
            />
          </div>
          <div className="grid grid-auto-fit gap-2">
            <label htmlFor="Sdate">Start Date</label>
            <input type="date" name="Sdate" id="Sdate" />
          </div>
          <div className="grid grid-auto-fit gap-2">
            <label htmlFor="Edate">End Date</label>
            <input type="date" name="Edate" id="Edate" />
          </div>

          <div className="grid grid-auto-fit gap-2">
            <label htmlFor="nTraveller">Travellers</label>
            <input
              className="border-b-[1px] border-b-[#000] outline-none h-[30px] px-[5px]"
              type="number"
              name="nTraveller"
              id="nTraveller"
              placeholder="Number of Travellers"
            />
          </div>
          <div className="grid grid-auto-fit gap-2">
            <label htmlFor="country">Country</label>
            <input
              className="border-b-[1px] border-b-[#000] outline-none h-[30px] px-[5px]"
              type="text"
              name="country"
              id="country"
              placeholder="Enter your country"
            />
          </div>
        </div>
        <div className="flex flex-col w-full pt-[20px]">
          <label htmlFor="message">Additional Information</label>
          <textarea
            className="border-b-[1px] border-b-[#000] outline-none px-[5px]"
            placeholder="Please enter any additional information about your trip."
            name="message"
            id="message"
            cols="30"
            rows="4"
          />
        </div>
        <button className="w-full my-[30px] py-[10px] bg-[#F3A800] hover:bg-[#c88e12] rounded-lg flex items-center justify-center">
          Submit Booking
        </button>
      </form>
    </div>
  );
};

export default Booking;
