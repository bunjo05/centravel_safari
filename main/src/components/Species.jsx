import React from "react";
import SpeciesDatabase from "./SpeciesDatabase";

const Species = () => {
  return (
    <div>
      <h1 className="text-center text-[30px] justify-center ">Species</h1>

      <div className="mx-[20px] my-[10px] gap-10">
        {SpeciesDatabase.map((Species) => (
          <div className="p-[15px] grid grid-auto-fit h-auto md:flex gap-5 my-[20px] rounded-md bg-[#fff] shadow-slate-700 shadow-sm">
            <img
              className="rounded-md md:w-[250px] flex"
              src={Species.img}
              alt=""
            />

            <div className="">
              <h1 className="text-[20px] font-bold">{Species.SpecieTitle}</h1>
              <h2 className=" italic">{Species.Category}</h2>
              <p>{Species.SpecieDescription}</p>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
};

export default Species;
