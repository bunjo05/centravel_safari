import React, { useEffect, useState } from "react";
import { Navigate, useParams } from "react-router-dom";
import { redirect } from "react-router-dom";
import { TiTick } from "react-icons/ti";
import { MdCancel } from "react-icons/md";
import { BsFillArrowRightCircleFill } from "react-icons/bs";
import { GiHummingbird } from "react-icons/gi";
import axios from "axios";
import Tablet from "./Tablet";

const TripDetails = () => {
  const { id } = useParams();
  const [trip, setTrip] = useState([]);
  const serverURL = "http://localhost:8001";

  const [serverTripName, setserverTripName] = useState("");
  const [serverMinPrice, setServerMinPrice] = useState("");
  const [serverSoloPrice, setserverSoloPrice] = useState("");
  const [serverIncludes, setserverIncludes] = useState("");
  const [serverExcludes, setserverExcludes] = useState("");
  const [serverDays, setserverDays] = useState("");
  // const [totalChildrenPrice, setTotalChildrenPrice] = useState("");
  // const [grandTotalAmount, setGrandTotal] = useState("");
  // const [totalAmount, setTotalAmount] = useState("");

  useEffect(() => {
    getTrips();
  }, []);

  function submit(e) {
    e.preventDefault();
    axios
      .post(`${serverURL}/api/bookings`, {
        name: data.name,
        phone: data.phone,
        email: data.email,
        country: data.country,
        date: data.date,
        time: data.time,
        travellerNumber: data.travellerNumber,
        children: data.children,
        country: data.country,
        tripName: serverTripName,
        minDays: serverDays,
        tripIncludes: serverIncludes,
        tripExcludes: serverExcludes,
        soloPrice: serverSoloPrice,
        bookingStatus: "Pending",
        paymentMode: "Cash on Arrival",
        minPrice: serverMinPrice,
      })
      .then(redirect("/trips"));
  }

  useEffect(() => {
    getTripsById();
  }, [id]);

  // console.log(serverIncludes);

  const getTripsById = async () => {
    const trip = await axios.get(`${serverURL}/api/trips/${id}`);
    setTrip(trip.data);
    setserverTripName(trip.data.tripName);
    setserverIncludes(trip.data.tripIncludes);
    setserverExcludes(trip.data.tripExcludes);
    setserverSoloPrice(trip.data.soloPrice);
    setserverDays(trip.data.minDays);
    setServerMinPrice(trip.data.minPrice);
  };

  const getTrips = async () => {
    const response = await axios.get(`${serverURL}/api/trips`);
    setTrip(response.data);
  };

  const [data, setData] = useState({
    name: "",
    phone: "",
    email: "",
    date: "",
    time: "",
    travellerNumber: "",
    children: "",
    country: "",
    tripName: "",
    minDays: "",
    tripIncludes: "",
    tripExcludes: "",
    soloPrice: "",
  });

  function handle(e) {
    const newdata = { ...data };
    newdata[e.target.id] = e.target.value;
    setData(newdata);
  }

  return (
    <div className="pb-[30px] pt-[130px] md:flex md:gap-10 gap-[20px] px-[30px]">
      <div className="w-full flex flex-col gap-[40px] md:mb-0 mb-[50px]">
        {/* <div className=" h-[200px] bg-gradient-to-r from-[#824026] to-[#F3A800]">
        <h2 className="Text flex justify-center text-center font-sans text-[50px] text-[#fff] align-center font-bold sm:pt-[40px] md:pt-[50px]">
          {trip.tripName}
        </h2>
      </div> */}
        {/* <div className="flex gap-5"> */}
        <div>
          <img
            className="w-full h-[280px] object-cover rounded-md"
            src={`${serverURL}/storage/${trip.tripImage}`}
            alt=""
          />
        </div>

        <div className="flex justify-between">
          <div>
            <h2 className="font-bold text-[30px]">{trip.tripName}</h2>
            {/* <div className="flex gap-1 items-center">
              <p>Suitable for </p>
              <p className="text-[20px] font-bold">{trip.minAge} years</p>
              <p>and above</p>
            </div> */}
          </div>
          <div className="flex gap-2 items-center ">
            {/* <p>From</p> */}
            <p className="text-[30px] font-bold">{`$${trip.minPrice} `}</p>
            <p>{` / ${trip.minDays} days`}</p>
          </div>
        </div>
        <div className="flex flex-col gap-2">
          <h2 className="text-[25px] font-bold">Description</h2>
          <p>{trip.description}</p>
        </div>

        <div className=" w-full px-[20px] pb-[40px]">
          <Tablet />
        </div>

        {/* <div className=" flex flex-col gap-2">
          <h2 className="font-bold text-[20px]">Trip Itinerary</h2>
          <div className="flex items-center gap-5">
            <i className="text-[20px]">
              <BsFillArrowRightCircleFill />
            </i>
            <p>{trip.itinerary}</p>
          </div>
        </div>

        <div className="flex justify-around">
          <div className="flex items-center gap-2"> */}
        {/* <div> */}
        {/* {serverIncludes.map((Includes, index) => {
          <ul key={index}>
            <li>{Includes}</li>
          </ul>;
        })} */}
        {/* <p>{List}</p> */}
        {/* </div> */}

        {/* <div>
              {trip.tripIncludes.map((tripData, index) => {
                return (
                  <ul className="flex items-center" key={index}>
                    <i className="text-[30px] text-[#008000]">
                      <TiTick />
                    </i>
                    <li>{tripData}</li>
                  </ul>
                );
              })}
            </div> */}
        {/* </div>
          <div className="flex items-center gap-2">
            <i className="text-[30px] text-[#FF0000]">
              <MdCancel />
            </i>
            <p>{trip.tripExcludes}</p>
          </div>
        </div>
        <div className="flex flex-col gap-2">
          <h2 className="font-bold text-[20px]">Species</h2>
          <div className="flex gap-2 items-center">
            <i className="text-[22px]">
              <GiHummingbird />
            </i>
            <p>{trip.species}</p>
          </div>
        </div>

        <div className="flex flex-col gap-2">
          <h2 className="font-bold text-[20px]">Trip Advise</h2>
          <div className="flex gap-2 items-center">
            <i className="text-[22px]">
              <BsFillArrowRightCircleFill />
            </i>
            <p>{trip.tripAdvise}</p>
          </div>
        </div> */}

        {/* <div>
          <div>
            <ul>
              <li>{trip.tripExcludes}</li>
            </ul>
          </div>
        </div> */}
      </div>
      {/* Booking Section */}
      <div className="mx-auto bg-[#fff] md:border-t-0 border-t-[5px] border-t-[#f8f] shadow-lg shadow-[#f9f] px-[20px] py-[15px] rounded-lg">
        <h2 className="font-bold text-center text-[20px] pb-[15px]">
          BOOK NOW
        </h2>
        <form className="w-full" onSubmit={(e) => submit(e)}>
          <div className="mb-5">
            <label
              htmlFor="name"
              className="mb-3 block text-base font-medium text-[#07074D]"
            >
              Full Name
            </label>
            <input
              type="text"
              name="name"
              id="name"
              onChange={(e) => handle(e)}
              value={data.name}
              placeholder="Full Name"
              className="w-full rounded-md border border-[#e0e0e0] bg-white py-3 px-6 text-base font-medium text-[#6B7280] outline-none focus:border-[#6A64F1] focus:shadow-md"
            />
          </div>
          <div className="mb-5">
            <label
              htmlFor="country"
              className="mb-3 block text-base font-medium text-[#07074D]"
            >
              Country
            </label>
            <input
              type="text"
              name="country"
              id="country"
              onChange={(e) => handle(e)}
              value={data.country}
              placeholder="Country"
              className="w-full rounded-md border border-[#e0e0e0] bg-white py-3 px-6 text-base font-medium text-[#6B7280] outline-none focus:border-[#6A64F1] focus:shadow-md"
            />
          </div>
          <div className="mb-5">
            <label
              htmlFor="phone"
              className="mb-3 block text-base font-medium text-[#07074D]"
            >
              Phone Number
            </label>
            <input
              type="text"
              name="phone"
              id="phone"
              onChange={(e) => handle(e)}
              value={data.phone}
              placeholder="Enter your phone number"
              className="w-full rounded-md border border-[#e0e0e0] bg-white py-3 px-6 text-base font-medium text-[#6B7280] outline-none focus:border-[#6A64F1] focus:shadow-md"
            />
          </div>
          <div className="mb-5">
            <label
              htmlFor="email"
              className="mb-3 block text-base font-medium text-[#07074D]"
            >
              Email Address
            </label>
            <input
              type="email"
              name="email"
              id="email"
              onChange={(e) => handle(e)}
              value={data.email}
              placeholder="Enter your email"
              className="w-full rounded-md border border-[#e0e0e0] bg-white py-3 px-6 text-base font-medium text-[#6B7280] outline-none focus:border-[#6A64F1] focus:shadow-md"
            />
          </div>
          <div className="-mx-3 flex flex-wrap">
            <div className="w-full px-3 sm:w-1/2">
              <div className="mb-5">
                <label
                  // htmlFor="date"
                  className="mb-3 block text-base font-medium text-[#07074D]"
                >
                  Expected Travel Date
                </label>

                <input
                  type="date"
                  name="date"
                  id="date"
                  onChange={(e) => handle(e)}
                  value={data.date}
                  className="w-full rounded-md border border-[#e0e0e0] bg-white py-3 px-6 text-base font-medium text-[#6B7280] outline-none focus:border-[#6A64F1] focus:shadow-md"
                />
              </div>
            </div>
            <div className="w-full px-3 sm:w-1/2">
              <div className="mb-5">
                <label
                  htmlFor="time"
                  className="mb-3 block text-base font-medium text-[#07074D]"
                >
                  Arrival Time
                </label>
                <input
                  type="time"
                  name="time"
                  id="time"
                  onChange={(e) => handle(e)}
                  value={data.time}
                  className="w-full rounded-md border border-[#e0e0e0] bg-white py-3 px-6 text-base font-medium text-[#6B7280] outline-none focus:border-[#6A64F1] focus:shadow-md"
                />
              </div>
            </div>
          </div>
          <div className="mb-5 pt-3">
            <label
              htmlFor="travellerNumber"
              className="mb-5 block text-base font-semibold text-[#07074D] sm:text-xl"
            >
              Number of Travellers
            </label>
            <div className="-mx-3 flex flex-wrap">
              <div className="w-full px-3 sm:w-1/2">
                <div className="mb-5">
                  <input
                    type="number"
                    name="travellerNumber"
                    id="travellerNumber"
                    onChange={(e) => handle(e)}
                    value={data.travellerNumber}
                    placeholder="Adults"
                    className="w-full rounded-md border border-[#e0e0e0] bg-white py-3 px-6 text-base font-medium text-[#6B7280] outline-none focus:border-[#6A64F1] focus:shadow-md"
                  />
                </div>
              </div>
              <div className="w-full px-3 sm:w-1/2">
                <div className="mb-5">
                  <input
                    type="number"
                    name="children"
                    id="children"
                    onChange={(e) => handle(e)}
                    value={data.children}
                    placeholder="Children"
                    className="w-full rounded-md border border-[#e0e0e0] bg-white py-3 px-6 text-base font-medium text-[#6B7280] outline-none focus:border-[#6A64F1] focus:shadow-md"
                  />
                </div>
              </div>
            </div>
          </div>

          <div>
            <button className="hover:shadow-form w-full rounded-md bg-[#6A64F1] py-3 px-8 text-center text-base font-semibold text-white outline-none">
              Book Now
            </button>
          </div>
        </form>
      </div>
      {/* </div> */}

      {/* End of Booking Section */}
      {/* </div> */}
      {/* <div className="md:px-[70px] px-[20px] pb-[40px]"><Tablet /></div> */}
    </div>
  );
};

export default TripDetails;
