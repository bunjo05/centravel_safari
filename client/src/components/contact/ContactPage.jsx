import axios from "axios";
import React, { useState } from "react";
import { useNavigate } from "react-router-dom";

const ContactPage = () => {
  const serverURL = "http://localhost:8001";

  const navigate = useNavigate();

  function submit(e) {
    e.preventDefault();
    axios
      .post(`${serverURL}/api/contact`, {
        names: data.names,
        email: data.email,
        phone: data.phone,
        message: data.message,
        subject: data.subject,
        status: "Unread",
      })
      .then(navigate("/thank-you"));
  }

  const [data, setData] = useState({
    names: "",
    email: "",
    phone: "",
    message: "",
    subject: "",
  });

  function handle(e) {
    const newdata = { ...data };
    newdata[e.target.id] = e.target.value;
    setData(newdata);
  }

  return (
    <div className="pt-[150px] md:gap-10 grid grid-auto-fit">
      <div className="md:mx-[20px] w-full">
        <form
          onSubmit={(e) => submit(e)}
          className="md:gap-[30px] pb-[30px] gap-[20px] shadow-md px-[10px] items-center justify-center grid rounded-md"
        >
          <h2 className="text-[40px] items-center flex justify-center font-bold">
            Contact Us
          </h2>

          <div className="flex gap-[100px]">
            <label className="font-bold" htmlFor="names">
              Full Names:
            </label>
            <input
              className="border-b-[1px] border-b-[#000] outline-none px-[5px] w-1/2"
              type="text"
              name="names"
              id="names"
              onChange={(e) => handle(e)}
              value={data.names}
              required
              placeholder="Full Names"
            />
          </div>
          <div className=" flex gap-20">
            <label className="font-bold" htmlFor="email">
              Email Address:
            </label>
            <input
              className="border-b-[1px] border-b-[#000] outline-none px-[5px] w-1/2"
              type="email"
              name="email"
              id="email"
              onChange={(e) => handle(e)}
              value={data.email}
              required
              placeholder="Enter Email Address"
            />
          </div>
          <div className=" flex gap-20">
            <label className="font-bold" htmlFor="phone">
              Phone Number:
            </label>
            <input
              className="border-b-[1px] border-b-[#000] outline-none px-[5px] w-1/2"
              type="number"
              name="phone"
              id="phone"
              onChange={(e) => handle(e)}
              value={data.phone}
              required
              placeholder="Enter Phone Number"
            />
          </div>

          <div className="flex gap-[100px]">
            <label className="font-bold" htmlFor="subject">
              Subject:
            </label>
            <input
              className="border-b-[1px] border-b-[#000] outline-none ml-[37px] px-[5px] w-1/2"
              type="text"
              name="subject"
              id="subject"
              onChange={(e) => handle(e)}
              value={data.subject}
              required
              placeholder="Please enter the subject here."
            />
          </div>

          <div className=" flex gap-[120px]">
            <label className="font-bold" htmlFor="message">
              Message:
            </label>
            <textarea
              className="border-b-[1px] border-b-[#000] outline-none px-[5px] w-1/2"
              placeholder="Please Enter your message"
              name="message"
              id="message"
              onChange={(e) => handle(e)}
              value={data.message}
              cols="30"
              rows="4"
              required
            />
          </div>
          <button
            type="submit"
            className="w-full bg-[#F3A800] hover:bg-[#c88e12] rounded-md py-[10px]"
          >
            Submit
          </button>
        </form>
      </div>
    </div>
  );
};

export default ContactPage;
