import React, { useState } from "react";
import TripsData from "../TripsData";
import Pagination from "./Pagination";

const TripsPage = () => {
  const [currentPage, setCurrentPage] = useState(1);
  const [postPerPage, setPostsPerPage] = useState(8);

  const lastPostIndex = currentPage * postPerPage;
  const firstPostIndex = lastPostIndex - postPerPage;
  const currentPosts = TripsData.slice(firstPostIndex, lastPostIndex);

  const [data, setData] = useState(currentPosts);

  const filterResult = (locationItem) => {
    let result = TripsData;
    if (locationItem.trim()) {
      result = TripsData.filter((curData) => {
        return curData.location.includes(locationItem);
      });
    }

    setData(result);
  };

  const filterResultSpecies = (locationSpecies) => {
    let result = TripsData;
    if (locationSpecies.trim()) {
      result = TripsData.filter((curData) => {
        return curData.species.includes(locationSpecies);
      });
    }
    setData(result);
  };

  const filterResultSites = (locationActivities) => {
    let result = TripsData;
    if (locationActivities.trim()) {
      result = TripsData.filter((curData) => {
        return curData.sites.includes(locationActivities);
      });
    }
    setData(result);
  };

  const filterResultPriceRange = (locationPrices) => {
    let result = TripsData;
    if (locationPrices.trim()) {
      result = TripsData.filter((curData) => {
        return curData.PriceRange.includes(locationPrices);
      });
    }

    setData(result);
  };

  return (
    <div className=" pt-[120px]">
      <div className="grid grid-auto-fit gap-5 mx-[40px] my-[20px] px-[10px] py-[20px] rounded-md shadow-md shadow-[#F3A800]">
        <select
          name="Region"
          id="Region"
          onChange={(e) => filterResult(e.target.value)}
          className="text-gray-600 focus:outline-none focus:border focus:border-[#F3A800] px-[10px] rounded-lg"
        >
          <option value="">Show all Regions</option>
          <option value="Central Uganda">Central Uganda</option>
          <option value="Western Uganda">Western Uganda</option>
          <option value="Eastern Uganda">Eastern Uganda</option>
          <option value="Northern Uganda">Northern Uganda</option>
          <option value="Southern Uganda">Southern Uganda</option>
        </select>

        <select
          name="Species"
          onChange={(e) => filterResultSpecies(e.target.value)}
          id="Species"
          className="text-gray-600 focus:outline-none focus:border focus:border-[#F3A800] px-[10px] rounded-lg"
        >
          <option value="">Show all Species</option>
          <option value="Carnivores">Carnivores</option>
          <option value="Primates">Primates</option>
          <option value="Reptiles">Reptiles</option>
          <option value="Herbivores">Herbivores</option>
          <option value="Birds">Birds</option>
          <option value="Butterflies">Butterflies</option>
          <option value="Amphibians">Amphibians</option>
        </select>

        <select
          onChange={(e) => filterResultSites(e.target.value)}
          name="sites"
          id="sites"
          className="text-gray-600 focus:outline-none focus:border focus:border-[#F3A800] px-[10px] rounded-lg"
        >
          <option value="">Show All Sites</option>
          <option value="National Parks">National Parks</option>
          <option value="Wildlife Reserves">Wildlife Reserves</option>
          <option value="Other Activites">Other Activities</option>
        </select>

        <select
          onChange={(e) => filterResultPriceRange(e.target.value)}
          name="PriceRange"
          id="PriceRange"
          className="text-gray-600 focus:outline-none focus:border focus:border-[#F3A800] px-[10px] rounded-lg"
        >
          <option value="">All Price Ranges</option>
          <option value="Below1000">Below $1,000</option>
          <option value="Between1000&2000">$1,000 - $2,000</option>
          <option value="Above2000">Above $2,000</option>
        </select>
      </div>
      <div>
        <div className=" items-center grid grid-auto-fit gap-10 mx-[20px] my-[20px] px-[10px] py-[20px]">
          {currentPosts.map((values) => {
            const {
              id,
              image,
              location,
              rating,
              ratingIcon,
              siteTitle,
              details,
              minPrice,
              maxPrice,
              calendar,
              Description,
              MoreDetailsButton,
              BookNowButton,
            } = values;
            return (
              <div className=" md:w-[300px]">
                <div className="">
                  <div
                    className=" hover:shadow-md hover:shadow-[#F3A800] font-sans rounded"
                    key={id}
                  >
                    <div>
                      <img
                        className=" md:w-[300px] md:h-[200px] sm:my-[10px] sm:w-[400px] transition duration-500 md:hover:scale-100"
                        src={image}
                        alt=""
                      />

                      <div className="flex justify-between pl-[10px] pr-[10px]">
                        <p className="text-[14px] mt-[2px] bg-[#F3A800] rounded-full px-[5px] hover:text-[#FFF] cursor-pointer">
                          {location}
                        </p>
                        <div className="flex">
                          <p className="text-[#F3A800] text-[14px] mt-[2px]">
                            {rating}
                          </p>
                          <i className="pt-[5px] ml-[5px] text-[#F3A800]">
                            {ratingIcon}
                          </i>
                        </div>
                      </div>
                      <h1 className="my-[5px] cursor-pointer font-bold text-[18px] hover:text-[#F3A800] mx-[10px]">
                        {siteTitle}
                      </h1>
                      <p className="border-b-[2px] border-[#F3A800] my-[5px] mx-[10px]">
                        {Description}
                      </p>
                      <div className="flex justify-between px-[10px] pb-[10px]">
                        <div className="flex">
                          <i className="mt-[5px] mr-[5px] text-[#F3A800] cursor-pointer">
                            {calendar}
                          </i>
                          <p className="hover:text-[#F3A800] cursor-pointer">
                            {details}
                          </p>
                        </div>
                        <p className="font-bold hover:text-[#F3A800] cursor-pointer ">
                          {minPrice} - {maxPrice}
                        </p>
                      </div>
                      <div className=" px-[5px] flex justify-between mx-[5px] mb-[10px]">
                        <button className="hover:text-[#F3A800]">
                          {MoreDetailsButton}
                        </button>
                        <button className="bg-[#F3A800] rounded-full px-[10px] hover:text-[#FFF] cursor-pointer">
                          {BookNowButton}
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            );
          })}
        </div>
        <Pagination
          totalPosts={TripsData.length}
          postsPerPage={postPerPage}
          setCurrentPage={setCurrentPage}
        />
      </div>
    </div>
  );
};

export default TripsPage;
