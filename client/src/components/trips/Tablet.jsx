import React, { useEffect, useState } from "react";
import { Link, useParams } from "react-router-dom";
import { FaArrowAltCircleRight } from "react-icons/fa";
// import TripsData from "../TripsData";
import axios from "axios";

const Tablet = () => {
  const { id } = useParams();
  const [trip, setTrip] = useState([]);
  const serverURL = "http://localhost:8001";

  const [serverIncludes, setServerIncludes] = useState([]);

  useEffect(() => {
    getTripsById();
  }, [id]);

  const getTripsById = async () => {
    const trip = await axios.get(`${serverURL}/api/trips/${id}`);
    setTrip(trip.data);
    setServerIncludes(trip.data.tripIncludes);
    // setServerIncludes(trip.tripIncludes);
  };

  // console.log(serverIncludes);

  // const routeParams = useParams();
  // const trip = TripsData.filter((trip) => trip.id === +routeParams.id)[0];

  const [ActiveSelect, setActiveSelect] = useState("itinerary");
  const getActiveSelect = (id) => {
    if (id === ActiveSelect) {
      return "bg-[#fff] shadow-md rounded-md py-[50px]";
    } else {
      return "hidden";
    }
  };

  const [ActiveButtonId, setActiveButtonId] = useState("itinerary");
  const getActiveButton = (id) => {
    if (id === ActiveButtonId) {
      return "Active";
    } else {
      return;
    }
  };

  const ItinerarySelect = () => {
    setActiveSelect("itinerary");
    setActiveButtonId("itinerary");
  };

  const IncludesSelect = () => {
    setActiveSelect("includes");
    setActiveButtonId("includes");
  };

  const ExcludesSelect = () => {
    setActiveSelect("excludes");
    setActiveButtonId("excludes");
  };

  const AdviseSelect = () => {
    setActiveSelect("advise");
    setActiveButtonId("advise");
  };

  const SpecieSelect = () => {
    setActiveSelect("species");
    setActiveButtonId("species");
  };

  // {
  //   setServerIncludes &&
  //     setServerIncludes.map((value) => (
  //       <ul>
  //         <li>{value}</li>
  //       </ul>
  //     ));
  // }

  return (
    <div className="flex gap-5">
      <div>
        <div className="px-[20px] py-[15px] rounded-md flex flex-col justify-between bg-[#f3f3]">
          <button
            onClick={ItinerarySelect}
            className={"px-[7px] py-[5px] " + getActiveButton("itinerary")}
          >
            Itinerary
          </button>
          <button
            onClick={IncludesSelect}
            className={"px-[7px] py-[5px] " + getActiveButton("includes")}
          >
            Includes
          </button>
          <button
            onClick={ExcludesSelect}
            className={"px-[7px] py-[5px] " + getActiveButton("excludes")}
          >
            Excludes
          </button>
          <button
            onClick={AdviseSelect}
            className={"px-[7px] py-[5px] " + getActiveButton("advise")}
          >
            Advise
          </button>
          <button
            onClick={SpecieSelect}
            className={"px-[7px] py-[5px] " + getActiveButton("species")}
          >
            Species
          </button>
        </div>
      </div>

      <div>
        <div className={"px-[10px] py-[15px] " + getActiveSelect("itinerary")}>
          {/* {trip.tripItinerary.map((values) => { */}
          {/* return ( */}
          <ul className="text-[15px] flex border-b-[1px] border-b-slate-600 py-[10px]  items-center gap-3">
            <li className="text-[20px]">
              <FaArrowAltCircleRight />
            </li>
            <li>{trip.itinerary}</li>
          </ul>
          {/* ); */}
          {/* })} */}
        </div>
        <div className={"px-[7px] py-[15px] " + getActiveSelect("includes")}>
          {/* <p>
            {serverIncludes.map((values) => {
              return (
                <ul>
                  <li>{values}</li>
                </ul>
              );
            })}
          </p> */}
        </div>

        {/* <p>{setServerIncludes}</p> */}

        <div className={"px-[7px] py-[15px] " + getActiveSelect("excludes")}>
          {/* {trip.tripExcludes.map((values) => {
            return ( */}
          <ul className="flex items-center gap-3">
            <li className="text-[20px]">
              <FaArrowAltCircleRight />
            </li>
            <ul>{trip.tripExcludes}</ul>
          </ul>
          {/* );
          })} */}
        </div>
        <div className={"px-[7px] py-[15px] " + getActiveSelect("advise")}>
          {/* {trip.tripAdvise.map((values) => {
            return ( */}
          <ul className="flex items-center gap-10 text-[15px] border-b-[1px] border-b-slate-600 py-[10px]">
            <li className="text-[20px]">
              <FaArrowAltCircleRight />
            </li>
            <li>{trip.tripAdvise}</li>
          </ul>
          {/* );
          })} */}
        </div>
        <div className={"px-[7px] py-[15px] " + getActiveSelect("species")}>
          {/* {trip.species.map((values) => {
            return ( */}
          <div className="flex items-center gap-3">
            <FaArrowAltCircleRight />
            <p>{trip.species}</p>
          </div>
          {/* );
          })} */}
          <div className="flex items-center gap-1">
            {/* <BiRightArrowAlt className="text-[30px]" /> */}
            <p>View all species and details about them - </p>

            <Link
              className="text-[#F3A800] underline hover:text-[#824026]"
              to="/species"
            >
              click here
            </Link>
          </div>
        </div>
      </div>
    </div>
  );
};

export default Tablet;
