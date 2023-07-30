import React from "react";
import { Route, Routes } from "react-router-dom";
import "./App.css";
import AboutPage from "./components/about/AboutPage";
import ContactPage from "./components/contact/ContactPage";
import Footer from "./components/footer/Footer";
import HomePage from "./components/home/HomePage";
import ExtTopNav from "./components/nav/ExtTopNav";
import Navbar from "./components/nav/NavBar";
import Species from "./components/Species";
import TripDetails from "./components/trips/TripDetails";
import TripsPage from "./components/trips/TripsPage";
import ThanksPage from "./components/contact/ThanksPage";
import Chat from "./components/Chat";

const App = () => {
  return (
    <>
      <div className="fixed w-full z-10">
        <ExtTopNav />
        <Navbar />
      </div>

      <Routes>
        <Route path="/" element={<HomePage />} />
        <Route path="/about" element={<AboutPage />} />
        <Route path="/trips" element={<TripsPage />} />
        <Route path="/species" element={<Species />} />
        <Route path="/contact" element={<ContactPage />} />

        <Route path="/details/:id" element={<TripDetails />} />
        <Route path="/thank-you" element={<ThanksPage />} />
        {/* <Route path="/northern-uganda" element={<NorthernUganda />} />
        <Route path="/eastern-uganda" element={<EasternUganda />} />
        <Route path="/western-uganda" element={<WesternUganda />} />
        <Route path="/central-uganda" element={<CentralUganda />} /> */}
      </Routes>
      <Chat />
      <Footer />
    </>
  );
};

export default App;
