import React, { useState } from "react";
import { GiCancel } from "react-icons/gi";
import { BsChatLeftTextFill } from "react-icons/bs";
import axios from "axios";

const Chat = () => {
  const serverURL = "http://localhost:8001";
  const [visible, setVisible] = useState(false);
  const [data, setData] = useState({
    name: "",
    phone: "",
    country: "",
    message: "",
  });

  function handle(e) {
    const newdata = { ...data };
    newdata[e.target.id] = e.target.value;
    setData(newdata);
  }

  function submit(e) {
    e.preventDefault();
    axios
      .post(`${serverURL}/api/chat`, {
        name: data.name,
        phone: data.phone,
        country: data.country,
        message: data.message,
        status: "Unread",
      })
      .then(setVisible(!visible));
  }

  return (
    <div className="fixed bottom-0 right-0 px-[20px] py-[10px]">
      <div>
        <button
          className="text-[20px] text-end mb-[10px]"
          onClick={() => setVisible(!visible)}
        >
          {visible ? (
            <i className="text-[#F3A801]">
              <GiCancel />
            </i>
          ) : (
            <div className="flex gap-[5px] items-center bg-[#F3A801] rounded-full px-[10px] py-[5px]">
              <BsChatLeftTextFill /> <p>Chat with us</p>
            </div>
          )}
        </button>
      </div>
      {visible && (
        <div className="bg-[#fff] px-[15px] py-[10px] rounded-md">
          <form onSubmit={(e) => submit(e)} className="flex flex-col gap-2">
            <div className="flex flex-col">
              <label htmlFor="name">Full Names:</label>
              <input
                className="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                type="text"
                name="name"
                id="name"
                onChange={(e) => handle(e)}
                placeholder="Enter your full Names"
              />
            </div>
            <div className="flex flex-col">
              <label htmlFor="phone">Phone Number:</label>
              <input
                className="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                type="tel"
                name="phone"
                id="phone"
                onChange={(e) => handle(e)}
                placeholder="Enter your Phone Number"
              />
            </div>
            <div className="flex flex-col">
              <label htmlFor="country">Country:</label>
              <input
                className="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                type="text"
                name="country"
                id="country"
                onChange={(e) => handle(e)}
                placeholder="Enter your Country"
              />
            </div>
            <div className="flex flex-col">
              <label htmlFor="message">Message:</label>
              <textarea
                className="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                name="message"
                id="message"
                cols="30"
                rows="5"
                onChange={(e) => handle(e)}
              >
                Enter your Message
              </textarea>
            </div>

            <button
              className="bg-[#F3A801] px-[10px] py-[5px] w-full rounded-md"
              type="submit"
            >
              Submit
            </button>
          </form>
        </div>
      )}
    </div>
  );
};

export default Chat;
