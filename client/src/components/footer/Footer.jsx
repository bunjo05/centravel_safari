import React from "react";
import { NavLink } from "react-router-dom";
import {
  AiFillInstagram,
  AiFillFacebook,
  AiFillTwitterSquare,
  AiFillYoutube,
  AiOutlineCopyrightCircle,
} from "react-icons/ai";

const Footer = () => {
  return (
    <div>
      <div className="grid grid-auto-fit bg-[#824026] text-[#fff] px-[30px] py-[40px] gap-5">
        <div className="flex items-center">
          <div className="flex-col">
            <h1 className="text-[30px] font-sans font-bold mb-[5px]">
              CENTRAVEL SAFARIS
            </h1>
            <p>
              The best Safari and Reliable Company for all you Travel in Uganda
            </p>
          </div>
        </div>

        <div>
          <h1 className="text-center text-[25px] mb-[20px]">Social Media</h1>
          <div className="flex gap-10 text-[40px] items-center justify-center">
            <AiFillInstagram />
            <AiFillFacebook />
            <AiFillTwitterSquare />
            <AiFillYoutube />
          </div>
        </div>

        {/* Subscribe */}
        {/* <form className="flex flex-col justify-center items-center" action="">
          <div className="flex gap-3">
            <input
              className="w-[270px] py-[10px] px-[5px] border-b-[1px] border-b-[#000] outline-none text-[#000] rounded-md"
              type="email"
              name="email"
              id="email"
              placeholder="Please Enter your Email address"
            />
            <button
              type="submit"
              className="bg-[#F3A800] hover:bg-[#c88e12] cursor-pointer px-[10px] py-[5px] rounded-md flex items-center"
            >
              Subscribe
            </button>
          </div>
        </form> */}
      </div>
      <div className="flex justify-center p-[20px] border-t-[10px] border-[#F3A800] border-w-[10px] font-bold">
        <div className="mt-[3px] mr-[5px] ">
          <AiOutlineCopyrightCircle />
        </div>
        <h1>CENTRAVEL SAFARIS || All rights reserved.</h1>
      </div>
    </div>
  );
};

export default Footer;
