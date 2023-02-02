import React from "react";
import MostPopular from "../trending/MostPopular";
import Trending from "../trending/Trending";
import Hero from "./Hero";
import WhyChooseUs from "./WhyChooseUs";

const HomePage = () => {
  return (
    <div>
      <Hero />
      <Trending />
      <WhyChooseUs />
      <MostPopular />
    </div>
  );
};

export default HomePage;
