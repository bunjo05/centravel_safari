import React from "react";
import { NavLink, useNavigate } from "react-router-dom";
import { IoPerson, IoPricetag, IoHome, IoLogOut } from "react-icons/io5";
import { useDispatch, useSelector } from "react-redux";
import { LogOut, reset } from "../features/authSlice";

const Sidebar = () => {
  const dispatch = useDispatch();
  const navigate = useNavigate();
  const { user } = useSelector((state) => state.auth);

  const logout = () => {
    dispatch(LogOut());
    dispatch(reset());
    navigate("/");
  };

  return (
    <div>
      <aside className="menu pl-2 has-shadow">
        <div className=" border-b-[#000] my-[10px] border-b-[1px]">
          <p className="menu-label">General</p>
          <ul className="menu-list">
            <li>
              <NavLink to={"/dashboard"}>Dashboard</NavLink>
            </li>
            <li>
              <NavLink to={"/products"}>Products</NavLink>
            </li>
          </ul>
        </div>

        {user && user.role === "admin" && (
          <div className=" border-b-[#000] my-[10px] border-b-[1px]">
            <p className="menu-label">Trip</p>
            <ul className="menu-list border-b-[#000] border-b-[1px]">
              <li>
                <NavLink to={"/trips"}>Trips</NavLink>
              </li>
            </ul>
          </div>
        )}

        {user && user.role === "admin" && (
          <div className=" border-b-[#000] my-[10px] border-b-[1px]">
            <p className="menu-label">Admin</p>
            <ul className="menu-list border-b-[#000] border-b-[1px]">
              <li>
                <NavLink to={"/users"}>Users</NavLink>
              </li>
            </ul>
          </div>
        )}
        {user && user.role === "admin" && (
          <div className=" border-b-[#000] my-[10px] border-b-[1px]">
            <p className="menu-label">Bookings</p>
            <ul className="menu-list border-b-[#000] border-b-[1px]">
              <li>
                <NavLink to={"/users"}>Confirmed Bookings</NavLink>
              </li>
              <li>
                <NavLink to={"/users"}>Pending Bookings</NavLink>
              </li>
            </ul>
          </div>
        )}
        <div className=" border-b-[#000] my-[10px] border-b-[1px]">
          <p className="menu-label">Settings</p>
          <ul className="menu-list border-b-[#000] border-b-[1px]">
            <li>
              <button onClick={logout} className="button is-white">
                <IoLogOut /> Logout
              </button>
            </li>
          </ul>
        </div>
      </aside>
    </div>
  );
};

export default Sidebar;
