import React from "react";

const ContactPage = () => {
  return (
    <div className="pt-[150px] md:gap-10 grid grid-auto-fit">
      <div className="px-[50px]">
        <div className="flex justify-center">
          <h2 className="text-[40px] flex justify-center font-bold">
            Our Location
          </h2>
        </div>

        <div className="flex gap-2 text-[18px]">
          <p>Tel:</p>
          <a className="font-bold" href="tel:+256755634165">
            +256755634165
          </a>
        </div>
        <div className="flex gap-2 text-[18px]">
          <p>Email:</p>
          <a className="font-bold" href="mailto:centravelsafaris@gmail.com">
            centravelsafaris@gmail.com
          </a>
        </div>
      </div>

      <div className="md:mx-[20px] w-full">
        <form
          action=""
          className="md:gap-[30px] pb-[30px] gap-[20px] shadow-md px-[10px] items-center justify-center grid rounded-md"
        >
          <h2 className="text-[40px] items-center flex justify-center font-bold">
            Contact Us
          </h2>
          {/* <div className="gap-20"> */}
          <div className="flex gap-[100px]">
            <label className="font-bold" htmlFor="names">
              Full Names:
            </label>
            <input
              className="border-b-[1px] border-b-[#000] outline-none px-[5px] w-1/2"
              type="text"
              name="names"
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
              placeholder="Enter Phone Number"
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
              cols="30"
              rows="4"
            />
          </div>
          <button
            type="submit"
            className="w-full bg-[#F3A800] hover:bg-[#c88e12] rounded-md py-[10px]"
          >
            Submit
          </button>
          {/* </div> */}
        </form>
      </div>
    </div>
  );
};

export default ContactPage;
