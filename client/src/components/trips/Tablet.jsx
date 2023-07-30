import React, { useEffect, useState } from "react";
import { Link, useParams } from "react-router-dom";
import { FaArrowAltCircleRight } from "react-icons/fa";
import { GiCancel } from "react-icons/gi";
import { TiTick } from "react-icons/ti";
import axios from "axios";

const Tablet = () => {
  const { id } = useParams();
  const [trip, setTrip] = useState([]);
  const serverURL = "http://localhost:8001";

  const [serverIncludes, setServerIncludes] = useState("");
  const [serverExcludes, setServerExcludes] = useState("");
  const [serverSpecies, setServerSpecies] = useState("");
  const [serverItinerary, setServerItinerary] = useState("");
  const [serverTripAdvise, setServerTripAdvise] = useState("");

  useEffect(() => {
    getTripsById();
  }, [id]);

  const getTripsById = async () => {
    const trip = await axios.get(`${serverURL}/api/trips/${id}`);
    setTrip(trip.data);
    setServerIncludes(trip.data.tripIncludes);
    setServerExcludes(trip.data.tripExcludes);
    setServerSpecies(trip.data.species);
    setServerItinerary(trip.data.itinerary);
    setServerTripAdvise(trip.data.tripAdvise);
  };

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

  const IncludesArray = serverIncludes.split(",");
  const ExcludesArray = serverExcludes.split(",");
  const SpeciesArray = serverSpecies.split(",");
  const ItineraryArray = serverItinerary.split(",");
  const TripAdviseArray = serverTripAdvise.split(",");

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

  return (
    <div className="md:flex gap-5 mt-[40px]">
      <div className="">
        <div className="px-[20px] py-[15px] rounded-md flex md:flex-col justify-between bg-[#F3A801]">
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

      <div className="w-full">
        <div className={"px-[10px] py-[15px] " + getActiveSelect("itinerary")}>
          {ItineraryArray.map((values) => {
            return (
              <div
                className="text-[15px] flex border-b-[1px] border-b-slate-600 py-[10px]  items-center gap-3"
                key={id}
              >
                <p>
                  <FaArrowAltCircleRight />
                </p>
                <p>{values}</p>
              </div>
            );
          })}
        </div>

        {/* Includes mapping */}
        <div className={"px-[7px] py-[15px] " + getActiveSelect("includes")}>
          {IncludesArray.map((values) => {
            return (
              <div
                className="text-[15px] flex border-b-[1px] border-b-slate-600 py-[10px]  items-center gap-3"
                key={id}
              >
                <p className="text-[#F3A801] text-[20px]">
                  <TiTick />
                </p>
                <p>{values}</p>
              </div>
            );
          })}
        </div>

        <div className={"px-[7px] py-[15px] " + getActiveSelect("excludes")}>
          {ExcludesArray.map((values) => {
            return (
              <div
                className="text-[15px] flex border-b-[1px] border-b-slate-600 py-[10px]  items-center gap-3"
                key={id}
              >
                <p className="text-[#FF0000] text-[20px]">
                  <GiCancel />
                </p>
                <p>{values}</p>
              </div>
            );
          })}
        </div>
        <div className={"px-[7px] py-[15px] " + getActiveSelect("advise")}>
          {TripAdviseArray.map((values) => {
            return (
              <div
                className="text-[15px] flex border-b-[1px] border-b-slate-600 py-[10px]  items-center gap-3"
                key={id}
              >
                <p>
                  <FaArrowAltCircleRight />
                </p>
                <p>{values}</p>
              </div>
            );
          })}
        </div>
        <div className={"px-[7px] py-[15px] " + getActiveSelect("species")}>
          {SpeciesArray.map((values) => {
            return (
              <div
                className="text-[15px] flex border-b-[1px] border-b-slate-600 py-[10px]  items-center gap-3"
                key={id}
              >
                <p>
                  <FaArrowAltCircleRight />
                </p>
                <p>{values}</p>
              </div>
            );
          })}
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
