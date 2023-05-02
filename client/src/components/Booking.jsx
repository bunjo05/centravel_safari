import React, { useEffect, useState } from "react";
import TripsData from "./TripsData";
import { useParams } from "react-router-dom";
import { FaArrowAltCircleRight } from "react-icons/fa";
import axios from "axios";

const Booking = () => {
  const { id } = useParams();
  const [trip, setTrip] = useState([]);

  useEffect(() => {
    getTripsById();
  }, [id]);

  const getTripsById = async () => {
    const trip = await axios.get(`http://localhost:5000/trips/${id}`);
    setTrip(trip.data);
  };

  // const routeParams = useParams();
  // const trip = TripsData.filter((trip) => trip.id === +routeParams.id)[0];

  const handleSubmission = (event) => {
    event.preventDefault();
    console.log(defaultPrice);
  };

  const [defaultPrice, setDefaultPrice] = useState(trip.Solo);

  // let [individuals, setIndividuals] = useState("");
  // const [error, setError] = useState("");

  // const getNumberOfTravellers = (event) => {
  //   if (individuals >= 1) {
  //     setDefaultPrice(parseInt(defaultPrice) * parseInt(++individuals));
  //   } else {
  //     setDefaultPrice(trip.Solo);
  //   }

  //   setIndividuals(event.target.value);
  //   if (individuals <= 1) {
  //     setError("Number should be more than 2");
  //   } else {
  //     setError("");
  //   }
  // };

  const [counter, setCounter] = useState(2);

  let incrementCounter = () => {
    setCounter(counter + 1);
  };
  if (counter >= 2) {
    incrementCounter = () =>
      setDefaultPrice(parseInt(defaultPrice) * parseInt(counter));
  } else {
  }

  let decrementCounter = () => {
    setCounter(counter - 1);
  };
  if (counter <= 2) {
    decrementCounter = () => {
      setDefaultPrice(parseInt(defaultPrice) / parseInt(counter));
    };
  } else {
    setDefaultPrice(parseInt(trip.Solo));
  }
  if (counter <= 1) {
    decrementCounter = () => setCounter(2);
  }

  const [ActiveDaysRadio, setActiveDaysRadio] = useState("DaysSelect");

  const getActiveDaysRadioSelect = (id) => {
    if (id === ActiveDaysRadio) {
      return "grid grid-auto-fit gap-2";
    } else {
      return "hidden";
    }
  };

  const [ActiveDaysRadioId, setActiveDaysRadioId] = useState();
  const getActiveDaysRadio = (id) => {
    if (id === ActiveDaysRadioId) {
      return "Active";
    } else {
      return;
    }
  };

  const DaysSelect = () => {
    setActiveDaysRadio("defaultDays");
    setActiveDaysRadioId("defaultDays");
  };

  const MoreDaysSelect = () => {
    setActiveDaysRadio("moreDays");
    setActiveDaysRadioId("moreDays");
  };

  let [days, setDays] = useState("");

  // let [amount, setAmount] = useState("");

  const getNumberOfDays = (event) => {
    setDays(event.target.value);

    if (days >= 3) {
      setDays(parseInt(++days) * 100);
    } else {
    }
  };
  console.log(days);

  const SoloSelect = () => {
    setDefaultPrice(trip.Solo);
    setActiveRadio("solo");
    setActiveRadioId("solo");
  };
  const CoupleSelect = () => {
    setDefaultPrice(trip.Couple);
    setActiveRadio("couple");
    setActiveRadioId("couple");
  };

  const GroupSelect = () => {
    setActiveRadio("GroupSelection");
    setActiveRadioId("GroupSelection");
  };

  const [ActiveRadio, setActiveRadio] = useState("SoloSelect");
  const getRadioSelect = (id) => {
    if (id === ActiveRadio) {
      return "grid grid-auto-fit gap-2";
    } else {
      return "hidden";
    }
  };

  const [ActiveRadioId, setActiveRadioId] = useState();
  const getActiveRadio = (id) => {
    if (id === ActiveRadioId) {
      return "Active";
    } else {
      return;
    }
  };

  return (
    <div className="md:flex justify-evenly pt-[100px]">
      <div className="my-[10px]  px-[10px] mx-[10px] shadow-lg flex flex-col items-center py-[10px] rounded-lg">
        <div className="flex my-[20px] m-2 p-2 gap-5 items-center  rounded-lg shadow-md">
          <img
            className="w-[190px] mx-[2px] rounded-lg"
            src={trip.image}
            alt=""
          />
          <div className="flex flex-col gap-3 justify-center">
            <h2 className="text-[20px] text-[#824026] font-bold text-center border-b-[1px]">
              {trip.TripName}
            </h2>
            <p>{trip.Description}</p>
            <div className="flex items-center gap-2 text-[#824026]">
              <p>Starting from </p>
              <p className="font-bold underline text-[20px]">{trip.MinPrice}</p>
            </div>
          </div>
        </div>

        {/* <div className="md:flex justify-evenly py-[20px] gap-20">
          <div className="flex md:pb-0 pb-10 flex-col gap-2">
            <p className="font-bold">BOOKING FEE INCLUDES</p>
            {trip.Tripincludes.map((values) => {
              return (
                <ul className="flex gap-2">
                  <FaArrowAltCircleRight />
                  <li>{values}</li>
                </ul>
              );
            })}
          </div>

          <div className="flex flex-col gap-2">
            <p className="font-bold"> BOOKING FEE EXCLUDES</p>
            {trip.Tripexcludes.map((values) => {
              return (
                <ul className="flex gap-2">
                  <FaArrowAltCircleRight />
                  <li>{values}</li>
                </ul>
              );
            })}
          </div>
        </div>*/}
      </div>
      <form
        onSubmit={handleSubmission}
        className="px-[30px] w-full md:w-1/2 py-[20px] pt-[30px] mb-[10px] mt-[20px] bg-[#fff] shadow-[#c3c3c3] shadow-md rounded-lg "
      >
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
          <div className="flex items-center">
            <div className="grid grid-auto-fit gap-2">
              <label htmlFor="Sdate">Travel Date</label>
              <input className="w-1/2" type="date" name="Sdate" id="Sdate" />
            </div>
            {/* <div className="form-check">
              <div className="flex gap-3">
                <input
                  defaultChecked={true}
                  type="radio"
                  name="DayDefaultRadio"
                  id="defaultDaysRadio"
                  onClick={DaysSelect}
                  className={"font-bold " + getActiveDaysRadio("defaultDays")}
                />
                <label htmlFor="defaultDaysRadio">3 Days Safari</label>
              </div>
              <div className="flex gap-3">
                <input
                  type="radio"
                  name="DayDefaultRadio"
                  id="moreDaysRadio"
                  onClick={MoreDaysSelect}
                />
                <label htmlFor="moreDaysRadio">Custom Days</label>
              </div>
            </div> */}
          </div>
          {/* <div className={" " + getActiveDaysRadioSelect("moreDays")}>
            <label htmlFor="days">Number of Days</label>

            <input
              type="number"
              className="border-b-[1px] border-b-[#000] outline-none h-[30px] px-[5px] "
              onChange={getNumberOfDays}
              name="days"
              id="days"
              value={days}
              placeholder="Number of Days"
            />
          </div> */}

          <div className="flex flex-col gap-2">
            <label htmlFor="nTraveller">Travellers</label>
            <div>
              <div className="flex justify-evenly">
                <div className="form-check">
                  <input
                    onClick={SoloSelect}
                    defaultChecked={true}
                    className={
                      " form-check-input appearance-none rounded-full h-4 w-4 border-2 border-gray-300 bg-white checked:bg-[#824026] checked:border-gray-300 focus:outline-none transition duration-200 mt-1 align-top bg-no-repeat bg-center bg-contain float-left mr-2 cursor-pointer " +
                      getActiveRadio("solo")
                    }
                    type="radio"
                    name="flexRadioDefault"
                    id="SoloRadio"
                  />
                  <label
                    className="form-check-label inline-block text-gray-800"
                    htmlFor="SoloRadio"
                  >
                    Solo
                  </label>
                </div>
                <div className="form-check">
                  <input
                    onClick={CoupleSelect}
                    className={
                      "form-check-input appearance-none rounded-full h-4 w-4 border-2 border-gray-300 bg-white checked:bg-[#824026] checked:border-gray-300 focus:outline-none transition duration-200 mt-1 align-top bg-no-repeat bg-center bg-contain float-left mr-2 cursor-pointer " +
                      getActiveRadio("couple")
                    }
                    type="radio"
                    name="flexRadioDefault"
                    id="CoupleRadio"
                  />
                  <label
                    className="form-check-label inline-block text-gray-800"
                    htmlFor="CoupleRadio"
                  >
                    Couple
                  </label>
                </div>
                <div className={"form-check "}>
                  <input
                    onClick={GroupSelect}
                    className={
                      "form-check-input appearance-none rounded-full h-4 w-4 border-2 border-gray-300 bg-white checked:bg-[#824026] checked:border-gray-300 focus:outline-none transition duration-200 mt-1 align-top bg-no-repeat bg-center bg-contain float-left mr-2 cursor-pointer " +
                      getActiveRadio("GroupSelection")
                    }
                    type="radio"
                    name="flexRadioDefault"
                    id="GroupRadio"
                  />
                  <label
                    className="form-check-label inline-block text-gray-800"
                    htmlFor="GroupRadio"
                  >
                    Group
                  </label>
                </div>
              </div>
            </div>

            <div className={"flex gap-2 " + getRadioSelect("GroupSelection")}>
              <button onClick={incrementCounter}> + </button>
              <p className="text-center font-bold">{counter}</p>
              <button onClick={decrementCounter}> - </button>
            </div>

            {/* <div
              className={
                "grid grid-auto-fit gap-2 " + getRadioSelect("GroupSelection")
              }
            >
              <label htmlFor="individuals">Number of Travellers</label>
              <input
                type="number"
                onChange={getNumberOfTravellers}
                className="border-b-[1px] border-b-[#000] outline-none h-[30px] px-[5px]"
                name="individuals"
                id="individuals"
                value={individuals}
                placeholder="Number of Travellers"
              />
              <p className="error text-[#f00] text-[12px]">{error && error}</p>
            </div> */}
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

        <button
          type="submit"
          className="w-full font-bold hover:text-[#fff] my-[30px] py-[10px] bg-[#F3A800] hover:bg-[#c88e12] rounded-lg flex items-center justify-center"
        >
          {`Submit Booking $ ${defaultPrice}`}
        </button>
      </form>
    </div>
  );
};

export default Booking;
