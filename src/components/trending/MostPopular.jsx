import React from "react";
import { useState } from "react";
import MostPopularTripData from "./MostPopularTripData";

const MostPopular = () => {
  const [data] = useState(MostPopularTripData);
  return (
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
  );
};

export default MostPopular;
