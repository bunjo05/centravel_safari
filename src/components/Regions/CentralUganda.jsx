import React from "react";
import { useState } from "react";
import TripsData from "../TripsData";
import { GrLinkPrevious, GrLinkNext } from "react-icons/gr";
import { Link } from "react-router-dom";

const CentralUganda = () => {
  const [data] = useState(TripsData);
  const dataCentral = [];

  return (
    <div className=" pt-[120px]">
      <div className="grid-auto-fit gap-5 mx-[20px] my-[20px]">
        {data.filter((values) => {
          const {
            id,
            image,
            location,
            rating,
            ratingIcon,
            siteTitle,
            details,
            minPrice,
            maxPrice,
            calendar,
            Description,
            MoreDetailsButton,
            BookNowButton,
          } = values;
          if (values.location === "Central Uganda") {
            dataCentral.push(values);
          }
        })}
        {dataCentral.map((item) => {
          return (
            <div
              key={item.id}
              className="p-[5px] hover:shadow-md hover:shadow-[#F3A800] font-sans rounded w-[300px]"
            >
              <img
                className="h-[200px] w-[300px] object-cover"
                src={item.image}
                alt=""
              />
              <div className="flex justify-between pl-[10px] pr-[10px]">
                <p className="text-[14px] mt-[2px] bg-[#F3A800] rounded-full px-[5px] hover:text-[#FFF] cursor-pointer">
                  {item.location}
                </p>
                <div className="flex">
                  <p className="text-[#F3A800] text-[14px] mt-[2px]">
                    {item.rating}
                  </p>
                  <i className="pt-[5px] ml-[5px] text-[#F3A800]">
                    {item.ratingIcon}
                  </i>
                </div>
              </div>
              <h1 className="my-[5px] cursor-pointer font-bold text-[18px] hover:text-[#F3A800] mx-[10px]">
                {item.siteTitle}
              </h1>
              <p className="border-b-[2px] border-[#F3A800] my-[5px] mx-[10px]">
                {item.Description}
              </p>
              <div className="flex justify-between px-[10px] pb-[10px]">
                <div className="flex">
                  <i className="mt-[5px] mr-[5px] text-[#F3A800] cursor-pointer">
                    {item.calendar}
                  </i>
                  <p className="hover:text-[#F3A800] cursor-pointer">
                    {item.details}
                  </p>
                </div>
                <p className="font-bold hover:text-[#F3A800] cursor-pointer ">
                  {item.minPrice} - {item.maxPrice}
                </p>
              </div>
              <div className=" px-[5px] flex justify-between mx-[5px] mb-[10px]">
                <button className="hover:text-[#F3A800]">
                  {item.MoreDetailsButton}
                </button>
                <button className="bg-[#F3A800] rounded-full px-[10px] hover:text-[#FFF] cursor-pointer">
                  {item.BookNowButton}
                </button>
              </div>
            </div>
          );
        })}
      </div>
      <div className="flex  justify-around my-[40px]">
        <Link to="/western-uganda">
          <div className="bg-[#F3A800] hover:bg-[#824026] cursor-pointer rounded-lg py-[5px] px-[10px] flex items-center gap-1 justify-center text-[15px] md:text-[20px]">
            <GrLinkPrevious />
            <h2>Western Uganda</h2>
          </div>
        </Link>
        <Link to="/eastern-uganda">
          <div className="bg-[#F3A800] hover:bg-[#824026] cursor-pointer rounded-lg py-[5px] px-[10px] flex items-center gap-1 justify-center text-[15px] md:text-[20px]">
            <h2>Eastern Uganda</h2>
            <GrLinkNext />
          </div>
        </Link>
      </div>
    </div>
  );
};

export default CentralUganda;
