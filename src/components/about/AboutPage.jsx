import React, { useState } from "react";
// import Volunteer from "../../assets/volunteer.JPG";
import "../../App.css";
import VolunteeringDatabase from "../volunteer/VolunteeringDatabase";

const AboutPage = () => {
  const [data] = useState(VolunteeringDatabase);
  return (
    <div className="pt-[110px]">
      {/* <h2>About Us</h2> */}
      <div className="sampleBackground justify-center items-center flex text-[#fff] text-[50px]">
        About Us
      </div>
      <div className="text-[25px] py-[45px] bg-[#fdf5e8] text-center justify-center items-center flex">
        <h2 className="w-[800px]">
          We provide a unique dream travel experience in Uganda, magnificent
          images and most importantly, amazing nature and people. We stand for
          high quality at fair prices!
        </h2>
      </div>
      <div className="px-[30px] text-[17px] py-[70px] justify-center flex flex-col gap-10 items-center">
        <p>
          <span className="font-bold">Centravel Safari</span> specialises in
          private safaris in Uganda and East Africa at large. We ensure you have
          the best experience on your tour with us as we provide you with the
          hidden exposure of the Pearl of Africa (Uganda). This is done out of
          LOVE to Uganda that we wish you gain as well through our committed to
          sustainable and responsible tourism and we only use lodges that
          believe in the future of our communities and animals.
        </p>
        <p>
          Apart from the regular scheduled trip itineraries, we also offer
          tailor-made safaris to all parts of Uganda that bring your safari
          dreams to life. We love to show you the famous natural wonders of this
          country, but also the hidden treasures. We take you from the best
          wildlife spots in Western Uganda to the source of the Nile in Eastern
          Uganda well as the endless water sports, crater views and game drives.
        </p>
      </div>

      <div className="sampleBackground justify-center items-center flex text-[#fff] text-[50px]">
        What we offer
      </div>
      <div className="px-[30px] text-[17px] py-[70px] justify-center flex flex-col gap-10 items-center">
        <p>
          What We Offer In addition to safari, mountain and beach we are happy
          to be able to organize an unforgettable experience into the local
          life, culture and people. Visiting markets with a knowledgeable guide
          or a cooking class where you can learn how to prepare local food.
        </p>
        <p>
          Being introduced to local artists, painters and wood carvers, where
          you can also learn and enhance your creativity. Besides the tours in
          and around Kampala we offer you also the possibility to visit the
          source of the Nile and difference activities like; Quad biking, hiking
          and other activities. We have an extensive network of hotels and
          private stays that we can offer. We can help you to organize transfers
          to/from the locations and have also some nice excursions that we
          recommend to our customers.
        </p>
      </div>
      <div className="VolunteerBackground justify-center items-center flex text-[#fff] text-[50px]">
        Volunteering Experience
      </div>
      <div className="px-[30px] text-[17px] py-[70px] justify-center flex flex-col gap-5">
        <p>
          As a way of giving back to the community,{" "}
          <span className="font-bold">Centravel Safaris</span> found it
          inevitable to work with a charity Organization{" "}
          <span className="font-bold">
            {" "}
            <a href="https://hopechildrenfoundations.org">
              Hope Children's Foundation
            </a>
          </span>{" "}
          that is based and operating in Uganda providing basic needs of life to
          the vulnerable and orphaned children by providing them with basic
          needs of life to them such as; Food, shelter, education, medication,
          parental love and care.
        </p>

        <p>
          For that matter any tourist who wishes to have some volunteering
          experience are welcome to our charity organization so as to bring
          change.
        </p>
      </div>
      <div className="font-bold text-[25px] text-center pb-[20px]">
        <h2>Volunteers in different activities</h2>
      </div>
      <div className="grid grid-auto-fit gap-5 pb-[30px] px-[15px]">
        {data.map((values) => {
          const { id, image } = values;
          return (
            <div key={id}>
              <img
                className="rounded-md h-[200px] w-[300px] object-cover"
                src={image}
                alt=""
              />
            </div>
          );
        })}
      </div>
    </div>
  );
};

export default AboutPage;
