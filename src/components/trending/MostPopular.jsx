import React from "react";
import { useState } from "react";
import DividerImage from "../../assets/divider.png";
import MostPopularTripData from "./MostPopularTripData";

const MostPopular = () => {
  const [data] = useState(MostPopularTripData);
  return (
    <div className="py-[150px] pb-[40px]">
      <div className="grid gap-1 justify-center">
        <h2 className="text-[30px] font-bold">Trending Places</h2>
        <img
          className="w-[200px] justify-center ml-[20px]"
          src={DividerImage}
          alt=""
        />
      </div>
      <div className="grid grid-auto-fit gap-10 mx-[20px] my-[40px]">
        {data.map((values) => {
          const { id, image, location, activities } = values;
          return (
            <div className="md:mx-[20px]" key={id}>
              <img src={image} alt="" />
              <div className="-mt-[40px] cursor-pointer bg-[#fff] grid absolute justify-center py-[5px] px-[10px] text-center shadow-md">
                <h2 className="text-[20px] font-bold">{location}</h2>
                <p className="text-[13px]">{activities}</p>
              </div>
            </div>
          );
        })}
      </div>
    </div>
  );
};

export default MostPopular;
