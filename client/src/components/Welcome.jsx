import React from "react";
import { useState } from "react";
import { useEffect } from "react";
import axios from "axios";
import { useSelector } from "react-redux";

const Welcome = () => {
  const [trips, setTrips] = useState([]);
  const [bookings, setBookings] = useState([]);

  useEffect(() => {
    getTrips();
  }, []);

  useEffect(() => {
    getBookings();
  }, []);

  const getTrips = async () => {
    const response = await axios.get("http://localhost:5000/trips");
    setTrips(response.data);
  };

  const getBookings = async () => {
    const response = await axios.get("http://localhost:5000/bookings");
    setBookings(response.data);
  };

  const { user } = useSelector((state) => state.auth);
  return (
    <div className="bg-[#fff9] px-[20px] py-[20px] rounded-md my-[10px] h-screen mx-[5px]">
      <h1 className="title">Dashboard</h1>
      <h2 className="subtitle">
        Welcome Back <strong>{user && user.name}</strong>
      </h2>
      <div className="grid grid-auto-fit gap-5 text-[#000] text-[20px] font-bold">
        <div className="bg-[#3495] rounded-md justify-center px-[5px] py-[10px]">
          <p>Tourist Attractions</p>
          <p>{trips.filter((trip) => trip).length}</p>
        </div>
        <div className="bg-[#3495] rounded-md px-[5px] py-[10px]">
          <p>Bookings</p>
          <p>{bookings.filter((booking) => booking).length}</p>
        </div>
        <div className="bg-[#3495] rounded-md px-[5px] py-[10px]">
          <p>Pending Bookings</p>
          <p>{trips.filter((trip) => trip).length}</p>
        </div>
        <div className="bg-[#3495] rounded-md px-[5px] py-[10px]">
          <p>Total Sales</p>
          <p>{trips.filter((trip) => trip).length}</p>
        </div>
      </div>
    </div>
  );
};

export default Welcome;
