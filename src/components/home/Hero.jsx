import React from "react";
import Typed from "react-typed";
import videoBg from "../../assets/running zebras.mp4";

const Hero = () => {
  return (
    <div className="text-white main flex justify-center items-center pt-[120px]">
      <video
        className="h-screen"
        src={videoBg}
        autoPlay
        loop
        muted
        playsInline
      />
      <div className="content max-w-[800px] items-center mt-[100px] mx-auto flex justify-center z-5 text-center">
        <h1 className="text-[40px] font-bold md:py-6">
          Your Choice for all Safaris
        </h1>
        <div className="flex justify-center items-center">
          <p className="text-[30px] font-bold py-4">We are</p>
          <Typed
            className="text-[30px] font-bold md:pl-4 pl-2"
            strings={["Affordable", "Flexible", "Trustable"]}
            typeSpeed={120}
            backSpeed={140}
            loop
          />
        </div>
        <button className="bg-[#F3A800] hover:bg-[#824026] border-b-[#fff] hover:border-[2px] hover:font-bold w-[200px] rounded-md font-medium my-7 mx-auto py-2 text-black hover:text-white">
          Get Started
        </button>
      </div>
    </div>
  );
};

export default Hero;
