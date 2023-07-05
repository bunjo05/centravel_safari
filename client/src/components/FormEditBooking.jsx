import axios from "axios";
import React, { useEffect, useState } from "react";
import { useNavigate, useParams } from "react-router-dom";

const FormEditBooking = () => {
  const [msg, setMsg] = useState("");
  const navigate = useNavigate();
  const { id } = useParams();

  const [fName, setfName] = useState("");
  const [lName, setlName] = useState("");
  const [email, setEmail] = useState("");
  const [pNumber, setpNumber] = useState("");
  const [sdate, setsdate] = useState("");
  const [country, setCountry] = useState("");
  const [message, setMessage] = useState("");

  useEffect(() => {
    const getBookingById = async () => {
      try {
        const response = await axios.get(
          `http://localhost:5000/bookings/${id}`
        );
        setfName(response.data.fName);
        setlName(response.data.lName);
        setEmail(response.data.email);
        setpNumber(response.data.pNumber);
        setsdate(response.data.sdate);
        setCountry(response.data.country);
        setMessage(response.data.message);
      } catch (error) {
        if (error.response) {
          setMsg(error.response.data.msg);
        }
      }
    };
    getBookingById();
  }, [id]);

  const updateBooking = async (e) => {
    e.preventDefault();
    try {
      await axios.patch(`http://localhost:5000/bookings/${id}`, {
        fName: fName,
        lName: lName,
        email: email,
        pNumber: pNumber,
        sdate: sdate,
        country: country,
        message: message,
      });
      navigate("/bookings");
    } catch (error) {
      if (error.response) {
        setMsg(error.response.data.msg);
      }
    }
  };

  return (
    <div>
      <form
        onSubmit={updateBooking}
        className="px-[30px] w-full md:w-1/2 py-[20px] pt-[30px] mb-[10px] mt-[20px] bg-[#fff] shadow-[#c3c3c3] shadow-md rounded-lg "
      >
        <h2 className="text-[25px] text-center font-bold border-b-[2px] border-b-[#824026] mb-[30px]">
          Booking Form
        </h2>
        <div className=" grid grid-auto-fit gap-5 items-center justify-center">
          <div className="grid grid-auto-fit gap-2">
            <label htmlFor="fName">First Name</label>
            <input
              className="border-b-[1px] border-b-[#000] outline-none h-[30px] px-[5px]"
              type="text"
              value={fName}
              onChange={(e) => setfName(e.target.value)}
              placeholder="First Name"
            />
          </div>
          <div className="grid grid-auto-fit gap-2">
            <label htmlFor="lName">Last Name</label>
            <input
              className="border-b-[1px] border-b-[#000] outline-none h-[30px] px-[5px]"
              type="text"
              value={lName}
              onChange={(e) => setlName(e.target.value)}
              placeholder="Last Name"
            />
          </div>
          <div className="grid grid-auto-fit gap-2">
            <label htmlFor="email">Email</label>
            <input
              className="border-b-[1px] border-b-[#000] outline-none h-[30px] px-[5px]"
              type="email"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              placeholder="Enter your Email Address"
            />
          </div>
          <div className="grid grid-auto-fit gap-2">
            <label htmlFor="pNumber">Phone Number</label>

            <input
              className="border-b-[1px] border-b-[#000] outline-none h-[30px] px-[5px]"
              type="tel"
              value={pNumber}
              onChange={(e) => setpNumber(e.target.value)}
              placeholder="Phone Number with country code"
            />
          </div>
          <div className="flex items-center">
            <div className="grid grid-auto-fit gap-2">
              <label htmlFor="Sdate">Travel Date</label>
              <input
                className="w-1/2"
                type="date"
                value={sdate}
                onChange={(e) => setsdate(e.target.value)}
              />
            </div>
          </div>

          <div className="grid grid-auto-fit gap-2">
            <label htmlFor="country">Country</label>
            <input
              className="border-b-[1px] border-b-[#000] outline-none h-[30px] px-[5px]"
              type="text"
              value={country}
              onChange={(e) => setCountry(e.target.value)}
              placeholder="Enter your country"
            />
          </div>
        </div>
        <div className="flex flex-col w-full pt-[20px]">
          <label htmlFor="message">Additional Information</label>
          <textarea
            className="border-b-[1px] border-b-[#000] outline-none px-[5px]"
            placeholder="Please enter any additional information about your trip."
            value={message}
            onChange={(e) => setMessage(e.target.value)}
            cols="30"
            rows="4"
          />
        </div>

        <button
          type="submit"
          className="w-full font-bold hover:text-[#fff] my-[30px] py-[10px] bg-[#F3A800] hover:bg-[#c88e12] rounded-lg flex items-center justify-center"
        >
          {`Update Booking`}
        </button>
      </form>
    </div>
  );
};

export default FormEditBooking;
