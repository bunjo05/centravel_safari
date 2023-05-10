import React from "react";
import { NavLink, useNavigate } from "react-router-dom";
// import logo from "../logo.png";
import { useDispatch, useSelector } from "react-redux";
import { LogOut, reset } from "../features/authSlice";

const Navbar = () => {
  const dispatch = useDispatch();
  const navigate = useNavigate();
  const { user } = useSelector((state) => state.auth);

  const logout = () => {
    dispatch(LogOut());
    dispatch(reset());
    navigate("/");
  };

  return (
    <div className="fixed w-full h-[60px] z-100 top-0 bg-[#3488bf] flex justify-between items-center px-[20px]">
      {/* <nav role="navigation" aria-label="main navigation"> */}
      <div className="navbar-brand">
        <NavLink to="/dashboard" className="navbar-item">
          <p className="text-[25px] font-bold text-[#fff]">CENTRAVEL SAFARIS</p>
        </NavLink>
      </div>

      <button onClick={logout} className="button is-light">
        Log out
      </button>
      {/* </nav> */}
    </div>
  );
};

export default Navbar;
