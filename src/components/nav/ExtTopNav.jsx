import React from "react";
import { FaFacebook, FaInstagram } from "react-icons/fa";

const ExtTopNav = () => {
  return (
    <div className="bg-[#F3A800] text-[#ffffff] flex justify-around  md:text-[15px] sm:text-[5px] font-sans p-1">
      <div className="flex pt-1 justify-evenly">
        <div className="pr-4 hover:text-[#000] hover:font-bold">
          <FaFacebook />
        </div>
        <div className="hover:text-[#000] hover:font-bold">
          <FaInstagram />
        </div>
      </div>
      <div className="hover:text-[#000] hover:font-bold">
        <a href="mailto:centravelsafaris@gmail.com">
          centravelsafaris@gmail.com
        </a>
      </div>
      <div className="flex hover:text-[#000] hover:font-bold">
        <a href="tel:+256755634165">+256755634165</a>
      </div>
    </div>
  );
};

export default ExtTopNav;
