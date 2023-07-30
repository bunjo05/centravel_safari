import React, { useState } from "react";
import { Link, NavLink } from "react-router-dom";
import { FaBars, FaTimes } from "react-icons/fa";
import CentravelLogo from "../../assets/safari_max_uganda.svg";

const Navbar = () => {
  const [nav, setNav] = useState(false);
  const handleClick = () => setNav(!nav);

  const [ActiveLinkId, setActiveLinkId] = useState("home");
  // Active button
  const getActiveLink = (id) => {
    if (id === ActiveLinkId) {
      return "font-bold bg-[#F3A800] px-[10px] rounded-md text-[#fff] ";
    } else {
      return "bg-[#824026]";
    }
  };

  const HomeSelect = () => {
    setActiveLinkId("home");
  };

  const AboutSelect = () => {
    setActiveLinkId("about");
  };

  const TripSelect = () => {
    setActiveLinkId("trip");
  };

  const ContactSelect = () => {
    setActiveLinkId("contact");
  };

  return (
    <div className="text-[20px] z-10 w-full h-[80px] flex  justify-between items-center px-[30px] bg-[#824026] text-gray-300 ">
      <div>
        <Link to="/">
          <img className="w-[80px]" src={CentravelLogo} alt="" />
          {/* <h1 className="pl-4 text-3xl font-bold text-[#FAF8F6]">CENTRAVEL</h1> */}
        </Link>
      </div>

      <ul className="hidden md:flex gap-10">
        <li
          onClick={HomeSelect}
          className={
            "hover:text-white hover:font-bold " + getActiveLink("home")
          }
        >
          <NavLink to="/">Home </NavLink>
        </li>
        <li
          onClick={AboutSelect}
          className={
            "hover:text-white hover:font-bold " + getActiveLink("about")
          }
        >
          <NavLink to="/about">About</NavLink>
        </li>
        <li
          onClick={TripSelect}
          className={
            "hover:text-white hover:font-bold " + getActiveLink("trip")
          }
        >
          <NavLink to="/trips">Trips</NavLink>
        </li>

        <li
          onClick={ContactSelect}
          className={
            "hover:text-white hover:font-bold " + getActiveLink("contact")
          }
        >
          <NavLink to="/contact">Contact</NavLink>
        </li>
      </ul>

      <div onClick={handleClick} className="md:hidden">
        {nav ? <FaTimes /> : <FaBars />}
      </div>

      <ul
        className={
          !nav
            ? "hidden"
            : " top-0 left-0 w-[400px] fixed md:hidden h-screen bg-[#824026] flex flex-col justify-center z-10 items-center"
        }
      >
        <div>
          <h1 className="pl-4 text-3xl font-bold text-[#FAF8F6]">CENTRAVEL</h1>
        </div>

        <li className="py-6 text-4xl">
          <NavLink to="/">Home</NavLink>
        </li>
        <li className="py-6 text-4xl">
          <NavLink to="/About">About</NavLink>
        </li>
        <li className="py-6 text-4xl">
          <NavLink to="/trips">Trips</NavLink>
        </li>

        <li className="py-6 text-4xl">
          <NavLink to="/contact">Contact</NavLink>
        </li>
      </ul>
    </div>
  );
};

export default Navbar;
