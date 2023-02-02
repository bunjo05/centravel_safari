import React from "react";
import DividerImage from "../../assets/divider.png";
import { FiPhoneCall } from "react-icons/fi";
import { FaGlassCheers, FaHandshake } from "react-icons/fa";

const WhyChooseUs = () => {
  return (
    <div className=" bg-orange-50 py-[70px]">
      <div className="grid gap-1 justify-center">
        <h2 className="text-[30px] font-bold">Why Choose Us</h2>
        <img
          className="w-[200px] justify-center ml-[50px]"
          src={DividerImage}
          alt=""
        />
      </div>
      <div className="grid grid-auto-fit mt-[20px] gap-10 mx-[40px]">
        <div className="pt-[10px]">
          <FiPhoneCall className="text-[40px] justify-center grid" />
          <h2 className="text-[25px] font-bold">24/7 On - Safari Support</h2>
          <p>
            Always there for you, from before you travel to after you return
            home.
          </p>
        </div>
        <div>
          <FaGlassCheers className="text-[50px] justify-center grid" />
          <h2 className="text-[25px] font-bold">Tailor-made Tour & Safaris</h2>
          <p>Unique personal suggestions – no obligation.</p>
        </div>
        <div>
          <FaHandshake className="text-[50px] justify-center grid" />
          <h2 className="text-[25px] font-bold">Best Price Guarantee</h2>
          <p>Unbeatable like-for-like itinerary pricing.</p>
        </div>
      </div>
    </div>
  );
};

export default WhyChooseUs;
