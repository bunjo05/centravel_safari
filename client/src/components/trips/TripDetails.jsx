import React, { useEffect, useState } from "react";
import { useParams } from "react-router-dom";
import { redirect } from "react-router-dom";
import axios from "axios";
import Tablet from "./Tablet";

const TripDetails = () => {
  const [loading, setLoading] = useState(false);
  const { id } = useParams();
  const [trip, setTrip] = useState([]);
  const serverURL = "http://localhost:8001";

  const [serverTripName, setserverTripName] = useState("");
  const [serverMinPrice, setServerMinPrice] = useState("");
  const [serverSoloPrice, setserverSoloPrice] = useState("");
  const [serverIncludes, setserverIncludes] = useState("");
  const [serverExcludes, setserverExcludes] = useState("");
  const [serverDays, setserverDays] = useState("");
  const [serverTripDescription, setServerTripDescription] = useState("");

  const [slideData, setSlideData] = useState("");

  // const [serverSlideData, setServerSlideData] = useState("");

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

  const getTripsById = async () => {
    setLoading(true);
    const trip = await axios.get(`${serverURL}/api/trips/${id}`);
    setTrip(trip.data);
    setserverTripName(trip.data.tripName);
    setserverIncludes(trip.data.tripIncludes);
    setserverExcludes(trip.data.tripExcludes);
    setserverSoloPrice(trip.data.soloPrice);
    setserverDays(trip.data.minDays);
    setServerMinPrice(trip.data.minPrice);
    setServerTripDescription(trip.data.description);

    setSlideData([
      trip.data.tripImage,
      trip.data.tripImage2,
      trip.data.tripImage3,
    ]);

    setLoading(false);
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

  // console.log(slideData);

  const descriptionArray = serverTripDescription.split("..");

  // const slideDataArray = slideData.split(",");

  function handle(e) {
    const newdata = { ...data };
    newdata[e.target.id] = e.target.value;
    setData(newdata);
  }

  return (
    <div className="pb-[30px] pt-[120px] md:flex md:gap-10 gap-[20px] px-[20px]">
      {loading ? (
        <div className="w-full h-screen flex flex-col items-center justify-center">
          <svg
            aria-hidden="true"
            class="inline w-[70px] h-[70px] mr-2 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
            viewBox="0 0 100 101"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
              fill="currentColor"
            />
            <path
              d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
              fill="currentFill"
            />
          </svg>
          <span class="sr-only">Loading...</span>
        </div>
      ) : (
        <div className="flex flex-col gap-[40px] md:mb-0 mb-[50px]">
          <img
            className="w-full h-[280px] object-cover rounded-md"
            src={`${serverURL}/storage/${trip.tripImage}`}
            alt=""
          />

          <div className="md:flex gap-[20px] w-full justify-between">
            <div className="md:w-[700px]">
              <div>
                <h2 className="font-bold text-[30px]">{trip.tripName}</h2>
              </div>
              <div className="flex gap-2 items-center ">
                <p className="text-[30px] font-bold">{`$${trip.minPrice} `}</p>
                <p>{` / ${trip.minDays} days`}</p>
              </div>

              <div className="flex flex-col gap-2">
                {descriptionArray.map((values) => {
                  return (
                    <div key={id} className="flex flex-col gap-5">
                      <p>{values}</p>
                    </div>
                  );
                })}
              </div>

              <Tablet />
            </div>

            <div className="md:w-[500px] mt-[30px] md:mt-0 mx-auto bg-[#fff] md:border-t-0 border-t-[5px] border-t-[#f8f] shadow-lg shadow-[#f9f] px-[20px] py-[15px] rounded-lg">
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
                    required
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
                    required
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
                    required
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
                    required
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
                        required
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
                        required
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
                          required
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
          </div>
        </div>
      )}
    </div>
  );
};

export default TripDetails;
