import React, { useEffect } from "react";
import { useState } from "react";
import axios from "axios";
import { useNavigate, useParams } from "react-router-dom";

const FormEditTrip = () => {
  const [msg, setMsg] = useState("");
  const navigate = useNavigate();
  const [TripImage, setTripImage] = useState("");
  const [TripName, setTripName] = useState("");
  const [Location, setLocation] = useState("");
  const [Site, setSite] = useState("");
  const [Rating, setRating] = useState("");
  const [Days, setDays] = useState("");
  const [Suitable, setSuitable] = useState("");
  const [Species, setSpecies] = useState("");
  const [TripAdvise, setTripAdvise] = useState("");
  const [TripIncludes, setTripIncludes] = useState("");
  const [TripExcludes, setTripExcludes] = useState("");
  const [TripItinerary, setTripItinerary] = useState("");
  const [Description, setDescription] = useState("");
  const [TripOverview, setTripOverview] = useState("");
  const [MinAge, setMinAge] = useState("");
  const [MinPrice, setMinPrice] = useState("");
  const [SoloPrice, setSoloPrice] = useState("");
  const [CouplePrice, setCouplePrice] = useState("");
  const [ShortDescription, setShortDescription] = useState("");
  const { id } = useParams();

  useEffect(() => {
    const getTripById = async () => {
      try {
        const response = await axios.get(`http://localhost:5000/trips/${id}`);
        setTripImage(response.data.TripName);
        setTripName(response.data.TripName);
        setLocation(response.data.Location);
        setSite(response.data.Site);
        setRating(response.data.Rating);
        setDays(response.data.Days);
        setSuitable(response.data.Suitable);
        setSpecies(response.data.Species);
        setTripAdvise(response.data.TripAdvise);
        setTripIncludes(response.data.TripIncludes);
        setTripExcludes(response.data.TripExcludes);
        setTripItinerary(response.data.TripItinerary);
        setDescription(response.data.Description);
        setTripOverview(response.data.TripOverview);
        setMinAge(response.data.MinAge);
        setSoloPrice(response.data.SoloPrice);
        setShortDescription(response.data.ShortDescription);
      } catch (error) {
        if (error.response) {
          setMsg(error.response.data.msg);
        }
      }
    };
    getTripById();
  }, [id]);

  const updateTrip = async (e) => {
    e.preventDefault();

    try {
      await axios.patch(`http://localhost:5000/trips/${id}`, {
        TripImage: TripImage,
        TripName: TripName,
        Location: Location,
        Site: Site,
        Rating: Rating,
        Days: Days,
        Suitable: Suitable,
        Species: Species,
        TripAdvise: TripAdvise,
        TripIncludes: TripIncludes,
        TripExcludes: TripExcludes,
        TripItinerary: TripItinerary,
        Description: Description,
        TripOverview: TripOverview,
        MinAge: MinAge,
        MinPrice: MinPrice,
        SoloPrice: SoloPrice,
        CouplePrice: CouplePrice,
        ShortDescription: ShortDescription,
      });
      navigate("/trips");
    } catch (error) {
      if (error.response) {
        setMsg(error.response.data.msg);
      }
    }
  };

  return (
    <div>
      <form
        onSubmit={updateTrip}
        // encType="multipart/form-data"
        className=" max-w-sm"
      >
        <div className="mb-6">
          <div className="md:w-full gap-5 flex flex-col">
            <input type="file" name="TripName" id="TripName" />
            <div class="relative">
              <input
                className="appearance-none bg-transparent  border-b border-teal-500 py-2 w-full text-gray-700 mr-3 py-1 px-2 leading-tight focus:outline-none"
                id="floating_filled"
                onChange={(e) => setTripName(e.target.value)}
                value={TripName}
                type="text"
                placeholder="Please enter Trip Name"
              />
              <label
                className="block text-gray-700 text-md font-bold mb-2"
                for="username"
              >
                Trip Name
              </label>
            </div>
            <input
              className="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-purple-500"
              id="Location"
              onChange={(e) => setLocation(e.target.value)}
              value={Location}
              type="text"
              placeholder="Please enter Trip Location"
            />
            <input
              className="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-purple-500"
              id="Days"
              onChange={(e) => setDays(e.target.value)}
              value={Days}
              type="number"
              placeholder="Please enter minimum Days"
            />
            <input
              className="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-purple-500"
              id="Suitable"
              onChange={(e) => setSuitable(e.target.value)}
              value={Suitable}
              type="text"
              placeholder="Who is suitable for this Trip"
            />
            <input
              className="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-purple-500"
              id="Site"
              onChange={(e) => setSite(e.target.value)}
              value={Site}
              type="text"
              placeholder="Please enter Trip Site"
            />
            <input
              className="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-purple-500"
              id="Rating"
              onChange={(e) => setRating(e.target.value)}
              name={Rating}
              type="number"
              placeholder="Please enter Trip Rating"
            />
            <input
              className="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-purple-500"
              id="Species"
              onChange={(e) => setSpecies(e.target.value)}
              value={Species}
              type="text"
              placeholder="Please enter Trip Species"
            />
            <input
              className="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-purple-500"
              id="TripAdvise"
              onChange={(e) => setTripAdvise(e.target.value)}
              value={TripAdvise}
              type="text"
              placeholder="Please enter Trip Advise"
            />
            <input
              className="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-purple-500"
              id="TripIncludes"
              onChange={(e) => setTripIncludes(e.target.value)}
              value={TripIncludes}
              type="text"
              placeholder="Please enter Trip Includes"
            />
            <input
              className="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-purple-500"
              id="TripExcludes"
              onChange={(e) => setTripExcludes(e.target.value)}
              value={TripExcludes}
              type="text"
              placeholder="Please enter Trip Excludes"
            />
            <input
              className="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-purple-500"
              value={TripItinerary}
              onChange={(e) => setTripItinerary(e.target.value)}
              id="TripItinerary"
              type="text"
              placeholder="Please enter Trip Itinerary"
            />
            <input
              className="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-purple-500"
              value={Description}
              onChange={(e) => setDescription(e.target.value)}
              id="Description"
              type="text"
              placeholder="Please enter Trip Description"
            />
            <input
              className="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-purple-500"
              value={TripOverview}
              onChange={(e) => setTripOverview(e.target.value)}
              id="TripOverview"
              type="text"
              placeholder="Please enter Trip Overview"
            />
            <input
              className="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-purple-500"
              value={MinAge}
              onChange={(e) => setMinAge(e.target.value)}
              id="MinAge"
              type="number"
              placeholder="Please enter minimum Age"
            />
            <input
              className="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-purple-500"
              id="MinPrice"
              onChange={(e) => setMinPrice(e.target.value)}
              value={MinPrice}
              type="number"
              placeholder="Please enter minimum Price"
            />
            <input
              className="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-purple-500"
              id="SoloPrice"
              onChange={(e) => setSoloPrice(e.target.value)}
              type="number"
              value={SoloPrice}
              placeholder="Please enter Solo Price"
            />
            <input
              className="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-purple-500"
              id="CouplePrice"
              onChange={(e) => setCouplePrice(e.target.value)}
              value={CouplePrice}
              type="number"
              placeholder="Please enter CouplePrice"
            />
          </div>
        </div>

        <div className="md:flex md:items-center">
          <div className="md:w-1/3"></div>
          <div className="md:w-2/3">
            <button
              className="shadow bg-purple-500 hover:bg-purple-400 focus:shadow-outline focus:outline-none text-white font-bold py-2 px-4 rounded"
              type="submit"
            >
              Update Trip
            </button>
          </div>
        </div>
      </form>
    </div>
  );
};
export default FormEditTrip;
